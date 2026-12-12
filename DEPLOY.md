# How deploys work

1. Edit a file on GitHub (pencil icon) or push a commit to `main`.
2. The **Deploy to cragsow.com** workflow runs (Actions tab). It takes about a minute.
3. Only changed files are uploaded to `public_html`. Files on the server that aren't in this repo are left alone.

To redeploy by hand: Actions tab > Deploy to cragsow.com > Run workflow.

## Settings (Settings > Secrets and variables > Actions)

Secrets (required):
- `FTP_SERVER`: e.g. `ftp.cragsow.com` (cPanel > FTP Accounts > Configure FTP Client)
- `FTP_USERNAME`: the cPanel FTP username
- `FTP_PASSWORD`: its password

Variables (optional, only if the defaults don't work):
- `FTP_SERVER_DIR`: default `public_html/`. If the FTP account's home is already public_html, set it to `./`
- `FTP_PROTOCOL`: default `ftps` (encrypted). Set to `ftp` only if FTPS fails.
- `FTP_PORT`: default `21`.

Removing a file from the repo removes it from the server on the next deploy (only files this workflow uploaded).
