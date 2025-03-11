# https://github.com/chuckstack/chuck-stack-nix/blob/main/nix-shell/postgresql-local/shell.nix
# https://jamey.thesharps.us/2019/05/29/per-project-postgres/
# https://mgdm.net/weblog/postgresql-in-a-nix-shell/
# https://zeroes.dev/p/nix-recipe-for-postgresql/
# https://github.com/wanderer-industries/wanderer/blob/main/flake.nix
{pkgs ? import <nixpkgs> {}}: let
  server = pkgs.postgresql;
  data = "$PWD/.postgres";
  host = "localhost";
  port = "5432";
  user = "postgres";
  database = "postgres";
  name = "pg";
  fullname = "PostgreSQL";
in
  pkgs.writeShellApplication {
    inherit name;
    runtimeInputs = [server];
    text = ''
      export PGDATA=${data}
      export PGHOST=${host}
      export PGPORT=${port}
      export PGUSER=${user}
      export PGDATABASE=${database}

      set -e

      function stop() {
        pg_ctl -D "${data}" -U postgres stop
      }

      function reset() {
        stop || true
        rm -rf "${data}"
        echo "${fullname} data directory cleared."
      }

      function setup() {
        if ! test -d "${data}"; then
        echo "Initializing ${fullname} database..."
        initdb -D "${data}" --no-locale --encoding=UTF8 --username="$PGUSER"
        # Configure authentication
        {
        echo "host all all 0.0.0.0/0 trust"
        echo "host all all ::/0 trust"
        } >> "${data}/pg_hba.conf"
        {
        echo "listen_addresses = '*'"
        echo "unix_socket_directories = '${data}'"
        echo "port = $PGPORT"
        echo "log_connections = on"
        echo "log_disconnections = on"
        echo "log_statement = 'all'"
        } >> "${data}/postgresql.conf"
        fi
      }

      function start() {
        [ ! -d "${data}" ] && setup

        HOST_COMMON="host\s\+all\s\+all"
        sed -i "s|^$HOST_COMMON.*127.*$|host all all 0.0.0.0/0 trust|" "${data}/pg_hba.conf"
        sed -i "s|^$HOST_COMMON.*::1.*$|host all all ::/0 trust|" "${data}/pg_hba.conf"

        pg_ctl                                                  \
          -D "${data}"                                          \
          -l "${data}/postgres.log"                             \
          -o "-c unix_socket_directories='${data}'"             \
          -o "-c listen_addresses='*'"                          \
          -o "-c port=$PGPORT"                                  \
          -o "-c log_destination='stderr'"                      \
          -o "-c logging_collector=on"                          \
          -o "-c log_directory='log'"                           \
          -o "-c log_filename='postgresql-%Y-%m-%d_%H%M%S.log'" \
          -o "-c log_min_messages=info"                         \
          -o "-c log_min_error_statement=info"                  \
          -o "-c log_connections=on"                            \
          start
      }

      function info() {
        pg_ctl -D "${data}" status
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
        psql --host "$PGHOST" --port "$PGPORT" --username "$PGUSER" --dbname "$PGDATABASE"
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
        echo "  console   Start psql console (and start server if needed)"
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
