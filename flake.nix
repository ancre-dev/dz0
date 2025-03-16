{
  inputs = {
    nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";
    # TODO: This should be removed once we migrate php and nodejs
    # https://lazamar.co.uk/nix-versions/?channel=nixpkgs-unstable&package=nodejs
    nixpkgs-old.url = "github:nixos/nixpkgs/d1c3fea7ecbed758168787fe4e4a3157e52bc808";
  };
  outputs = {
    nixpkgs,
    nixpkgs-old,
    ...
  }: let
    systems = nixpkgs.lib.systems.flakeExposed;
  in {
    formatter = nixpkgs.lib.genAttrs systems (
      system: let
        pkgs = nixpkgs.legacyPackages.${system};
      in
        pkgs.alejandra
    );
    devShells = nixpkgs.lib.genAttrs systems (system: let
      pkgs = nixpkgs.legacyPackages.${system};
      pkgs-old = import nixpkgs-old {
        inherit system;
        config.permittedInsecurePackages = [
          "nodejs-12.22.11"
        ];
      };
      php = php: {
        inherit php;
        inherit (php.packages) composer;
      };
      # nodejs = nodejs: {
      #   inherit nodejs;
      #   corepack = pkgs.runCommand "corepack-enable" {} ''
      #     mkdir -p $out/bin
      #     ${nodejs}/bin/corepack enable --install-directory $out/bin
      #   '';
      # };
      mariadb = pkgs.callPackage ./nix/mariadb.nix {};
      postgres = pkgs.callPackage ./nix/postgres.nix {};
    in {
      default = pkgs.mkShell {
        nativeBuildInputs = [postgres mariadb];
        packages = builtins.attrValues (
          {
            inherit (pkgs) nixd nil alejandra;
            inherit (pkgs) python310;
            inherit (pkgs-old) nodejs-12_x;
          }
          // php pkgs-old.php74
          # // nodejs pkgs.nodejs-slim_22
        );
      };
    });
  };
}
