# https://discord.com/channels/1133342557494067232/1344665808353103933/1344666378073931806
# https://jeancharles.quillet.org/posts/2022-01-30-Local-mariadb-server-with-nix-shell.html
# Wrapper script to run a project local database
{
  pkgs,
  name ? "mdb",
  home ? "$PWD/.mariadb",
}: let
  server = pkgs.mariadb;
  data = "${home}/data";
  pid = "${home}/${name}.pid";
  socket = "${home}/${name}.sock";
  log = "${home}/${name}.log";
  fullname = "MariaDB";
in
  pkgs.writeShellApplication {
    inherit name;
    runtimeInputs = [server];
    text = ''
      function stop() {
        echo "Stopping ${fullname} server..."
        if [ -S "${socket}" ]; then
          mariadb-admin -u root --socket="${socket}" shutdown || true
        fi
        if [ -f "${pid}" ]; then
          echo "Killing process $(cat "${pid}")..."
          kill "$(cat "${pid}")" || true
          rm -f "${pid}"
        fi
        if [ -S "${socket}" ]; then
          echo "Removing socket file ${socket}..."
          rm -f "${socket}"
        fi
        echo "${fullname} server stopped."
      }

      function reset() {
        stop || true
        echo "Removing data directory ${home}..."
        rm -rf "${home}"
        echo "${fullname} data directory cleared."
      }

      function setup() {
        mkdir -p "${home}"
        if [ ! -d "${data}" ]; then
            echo "Initializing ${fullname} database in ${data}..."
            # Make sure to use normal authentication method otherwise we can only
            # connect with unix account. But users do not actually exists in nix.
            if ! mariadb-install-db \
            --no-defaults \
            --auth-root-authentication-method=normal \
            --basedir="${server}" \
            --datadir="${data}" \
            --pid-file="${pid}"; \
            then
              echo "Failed to initialize database. Check permissions on ${home}" >&2
              exit 1
            fi
        fi
      }

      function start() {
        # Make sure any old instances are stopped
        stop > /dev/null 2>&1 || true

        setup

        echo "Starting ${fullname} server..."
        # Print the exact command we're running
        echo "Running: mariadbd --no-defaults --skip-networking --datadir=${data} --pid-file=${pid} --socket=${socket}"

        # Starts the daemon with explicit socket path
        mariadbd \
        --no-defaults \
        --skip-networking \
        --datadir="${data}" \
        --pid-file="${pid}" \
        --socket="${socket}" \
        > "${log}" 2>&1 &

        # Wait for the server to be ready
        local attempts=0
        local max_attempts=30
        echo "Waiting for server to start (checking PID and socket files)..."

        while [ $attempts -lt $max_attempts ]; do
          sleep 1
          attempts=$((attempts + 1))

          if [ ! -f "${pid}" ]; then
            echo "Waiting for PID file ($attempts/$max_attempts)..."
            continue
          fi

          if ! kill -0 "$(cat "${pid}")" 2>/dev/null; then
            echo "Process died. Check log at ${log}" >&2
            exit 1
          fi

          if [ ! -S "${socket}" ]; then
            echo "Waiting for socket file ($attempts/$max_attempts)..."
            continue
          fi

          # Both PID and socket exist
          break
        done

        if [ $attempts -ge $max_attempts ]; then
          echo "Error: Server failed to start properly after $max_attempts seconds" >&2
          echo "Last 10 lines of log file:" >&2
          tail -n 10 "${log}" >&2
          echo "Full log file available at: ${log}" >&2
          exit 1
        fi

        # Verify we can actually connect
        if ! mariadb-admin -u root --socket="${socket}" ping > /dev/null 2>&1; then
          echo "Server started but connection test failed" >&2
          echo "Check log at ${log}" >&2
          exit 1
        fi

        echo "${fullname} server started successfully."
        echo "Connect using: mariadb -u root --socket=${socket}"
      }

      function info() {
        if [ -f "${pid}" ] && kill -0 "$(cat "${pid}")" 2>/dev/null; then
          if [ -S "${socket}" ]; then
            mariadb-admin -u root --socket="${socket}" status
          else
            echo "PID file exists at ${pid} but socket file ${socket} is missing."
            return 1
          fi
        else
          echo "Server not running."
          return 1
        fi
      }

      function status() {
        if ! info > /dev/null 2>&1; then
          echo "${fullname} server is not running."
        else
          echo "${fullname} server is running."
          info
        fi
      }

      function console() {
        if ! info > /dev/null 2>&1; then
          start
        fi
        echo "Connecting to ${fullname} console..."
        mariadb -u root --socket="${socket}"
      }

      function log_view() {
        if [ -f "${log}" ]; then
          cat "${log}"
        else
          echo "Log file not found at ${log}"
          return 1
        fi
      }

      function help() {
        echo "${fullname} development CLI"
        echo ""
        echo "Usage: ${name} COMMAND"
        echo ""
        echo "Commands:"
        echo "  start     Start ${fullname} server (and setup data directory if needed)"
        echo "  stop      Stop ${fullname} server"
        echo "  status    Check ${fullname} server status"
        echo "  setup     Setup ${fullname} data directory"
        echo "  reset     Stop ${fullname} server and clear data directory"
        echo "  console   Start mariadb console (and start server if needed)"
        echo "  info      Show ${fullname} server info"
        echo "  log       View server log file"
        echo "  help      Show this help message"
        echo ""
        echo "Data directory: ${data}"
        echo "PID file: ${pid}"
        echo "Socket file: ${socket}"
        echo "Log file: ${log}"
        echo ""
      }

      # Parse command
      if [[ $# -eq 0 ]]; then
        help
        exit 1
      fi

      COMMAND="$1"
      shift

      case "$COMMAND" in
        start) start "$@" ;;
        stop) stop "$@" ;;
        status) status "$@" ;;
        setup) setup "$@" ;;
        reset) reset "$@" ;;
        console) console "$@" ;;
        info) info "$@" ;;
        log) log_view "$@" ;;
        help) help ;;
        *)
        echo "Error: Unknown command '$COMMAND'"
        help
        exit 1
        ;;
      esac

      echo "${fullname} development CLI available. Use '${name} help' for available commands."
    '';
  }
