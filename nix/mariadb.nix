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
      export MARIADB_DATA_DIR="${data}"
      export MARIADB_SOCKET="${socket}"
      export MARIADB_PID="${pid}"

      function stop() {
      mariadb-admin -u root --socket="${socket}" shutdown || true
      if [ -f "${pid}" ]; then
      kill "$(cat "${pid}")" || true
      rm -f "${pid}"
      fi
      }

      function reset() {
      stop || true
      rm -rf "${home}"
      echo "${fullname} data directory cleared."
      }


      function setup() {
      if ! test -d "${home}"; then
      echo "Initializing ${fullname} database..."
      mkdir -p "${data}"
      # Make sure to use normal authentication method otherwise we can only
      # connect with unix account. But users do not actually exists in nix.
      mariadb-install-db \
      --no-defaults \
      --auth-root-authentication-method=normal \
      --basedir="${server}" \
      --datadir="${data}" \
      --pid-file="${pid}"
      fi
      }

      function start() {
      [ ! -d "${home}" ] && setup
      # Starts the daemon
      # - Don't load global defaults in /etc with `--no-defaults`
      # - Disable networking with `--skip-networking` and only use the socket so
      #   multiple instances can run at once
      mariadbd \
      --no-defaults \
      --skip-networking \
      --datadir="${data}" \
      --pid-file="${pid}" \
      --socket="${socket}" 2> "${log}" &
      echo $! > "${pid}"
      # Wait for the server to be ready
      while ! mariadb-admin ping --socket="${socket}" 2>/dev/null; do
      sleep 1
      done
      echo "${fullname} server started."
      }

      function info() {
      if [ -f "${pid}" ] && kill -0 "$(cat "${pid}")" 2>/dev/null; then
      mariadb-admin -u root --socket="${socket}" status
      else
      return 1
      fi
      }

      function status() {
      if ! info > /dev/null 2>&1; then
      echo "${fullname} server is not running."
      else
      echo "${fullname} server is running."
      fi
      }

      function console() {
      if ! info > /dev/null 2>&1; then
      start
      fi
      mariadb -u root --socket="${socket}"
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
      echo "  help      Show this help message"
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
