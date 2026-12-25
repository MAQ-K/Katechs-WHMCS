#!/bin/sh
# Screenshots preview pages with headless Chrome: ./shots.sh page.php [height]
S='C:\Users\eltanany 01007675193\AppData\Local\Temp\claude\s\751200393520\scratchpad'
rm -rf "/c/Users/eltanany 01007675193/AppData/Local/Temp/claude/s/751200393520/scratchpad/chrome-prof"
for p in "$@"; do
  n=$(echo "$p" | sed 's/[^a-zA-Z0-9]/_/g')
  "/c/Program Files/Google/Chrome/Application/chrome.exe" --headless=new --disable-gpu --hide-scrollbars --user-data-dir="$S\\chrome-prof" --window-size=${W:-1440},${H:-6000} --virtual-time-budget=6000 --screenshot="$S\\shots\\$n.png" "http://localhost:${PORT:-8080}/${FRAME:+_frame?w=390&src=/}$p$(case $p in *\?*) echo '&shot=1';; *) echo ?shot=1;; esac)" >/dev/null 2>&1
  echo "$S\\shots\\$n.png"
done
