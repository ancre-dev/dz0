{
  inputs = {
    nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";
  };
  outputs = {nixpkgs, ...}: let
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
      php = php: {
        inherit php;
        inherit (php.packages) composer;
      };
      nodejs = nodejs: {
        inherit nodejs;
        corepack = pkgs.runCommand "corepack-enable" {} ''
          mkdir -p $out/bin
          ${nodejs}/bin/corepack enable --install-directory $out/bin
        '';
      };
      mariadb = pkgs.callPackage ./nix/mariadb.nix {};
    in {
      default = pkgs.mkShell {
        nativeBuildInputs = [mariadb];
        packages = builtins.attrValues (
          {
            inherit (pkgs) nixd nil alejandra pdftk;
          }
          // php pkgs.php84
          // nodejs pkgs.nodejs-slim_22
        );
      };
    });
  };
}
