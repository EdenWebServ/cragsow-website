# How deploys work

1. Edit a file on GitHub (pencil icon) or push a commit to `main`.
2. The **Deploy to cragsow.com** workflow runs (Actions tab). It takes about a minute.
3. Only changed files are uploaded to `public_html`. Files on the server that aren't in this repo are left alone.

To redeploy by hand: Actions tab > Deploy to cragsow.com > Run workflow.

## Settings (Settings > Secrets and variables > Actions)

Secrets (required):
- `FTP_SERVER`: e.g. `ftp.cragsow.com` (cPanel > FTP Accounts > Configure FTP Client)
- `FTP_USERNAME`: `deploy@cragsow.com` (a cPanel FTP account whose directory is public_html)
- `FTP_PASSWORD`: that FTP account's password

Variables (optional, only if the defaults don't work):
- `FTP_SERVER_DIR`: default `./` (the deploy FTP account deploy@cragsow.com opens straight in public_html). If you switch to the main cPanel account, set it to `public_html/`
- `FTP_PROTOCOL`: default `ftps` (encrypted). Set to `ftp` only if FTPS fails.
- `FTP_PORT`: default `21`.

Removing a file from the repo removes it from the server on the next deploy (only files this workflow uploaded).
