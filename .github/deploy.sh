#!/usr/bin/env bash
# Finds WordPress on the server, then mirrors the Replex themes into it.
set -euo pipefail

: "${FTP_HOST:?}" "${FTP_USERNAME:?}" "${LFTP_PASSWORD:?}"
port="${FTP_PORT:-21}"
host="${FTP_HOST#*://}"
host="${host%%/*}"
themes=("replex" "replex-cyber")

scheme=ftp
[ "$port" = 22 ] && scheme=sftp
[ "$port" = 990 ] && scheme=ftps

remote() {
  lftp --norc -c "
    set cmd:fail-exit yes;
    set net:timeout 30;
    set net:max-retries 3;
    set ftp:ssl-force yes;
    set ftp:ssl-protect-data yes;
    set ssl:verify-certificate yes;
    set sftp:auto-confirm yes;
    open --user \"$FTP_USERNAME\" --env-password -p $port $scheme://$host;
    $1"
}

echo "Connecting"
remote "cls -1 > /dev/null"

if [ -n "${WP_DIR:-}" ]; then
  candidates=("$WP_DIR")
else
  candidates=("." "public_html" "public_html/replexsolutions.com" "replexsolutions.com" "domains/replexsolutions.com/public_html")
fi

found=""
for dir in "${candidates[@]}"; do
  if remote "cd \"$dir/wp-content/themes\"" 2>/dev/null; then
    found="$dir"
    break
  fi
done

if [ -z "$found" ]; then
  echo "::error::WordPress was not found. Finish installing it, or set the repository variable WP_DIR to its folder on the server."
  exit 1
fi

echo "WordPress found in: $found"
for theme in "${themes[@]}"; do
  path="wp-content/themes/$theme"
  remote "mirror --reverse --delete --verbose --no-perms \"$path\" \"$found/$path\""
  echo "Uploaded: $theme"
done
