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
dir="$found/wp-content/themes"

# Upload complete copies next to the live themes first. WordPress ignores folders that start with a dot.
for theme in "${themes[@]}"; do
  remote "mirror --reverse --delete --verbose --no-perms \"wp-content/themes/$theme\" \"$dir/.$theme-new\""
  echo "Uploaded: $theme"
done

# Then swap them in by renaming, so the site never runs a half-uploaded theme.
swap="cd \"$dir\";"
for theme in "${themes[@]}"; do
  if remote "cd \"$dir/.$theme-old\"" 2>/dev/null; then
    remote "rm -r \"$dir/.$theme-old\""
  fi
  if remote "cd \"$dir/$theme\"" 2>/dev/null; then
    swap+=" mv \"$theme\" \".$theme-old\";"
  fi
  swap+=" mv \".$theme-new\" \"$theme\";"
done
if ! remote "$swap"; then
  echo "::error::The swap failed. Putting back any theme that is missing."
  for theme in "${themes[@]}"; do
    remote "cd \"$dir/$theme\"" 2>/dev/null || remote "cd \"$dir\"; mv \".$theme-old\" \"$theme\""
  done
  exit 1
fi
echo "Live: ${themes[*]}"

for theme in "${themes[@]}"; do
  if remote "cd \"$dir/.$theme-old\"" 2>/dev/null; then
    remote "rm -r \"$dir/.$theme-old\""
  fi
done
