# Modelflare AI Provider for WordPress

Adds Modelflare to the WordPress 7.0 AI Client: one Modelflare **Smart API Key** for every text model available to your account. WordPress creates the Modelflare entry under **Settings → Connectors**, where the key is stored.

为 WordPress 7.0 AI Client 增加 Modelflare：一个 Smart API Key，调用你账号可用的全部文本模型。

- Get a key / 获取 Key: https://modelflare.dev/sign-up?utm_source=wordpress&utm_medium=plugin&utm_campaign=integrations
- Base URL / 地址: **Settings → Modelflare** — Global `https://modelflare.dev/v1` (default) or China `https://origin.modelflare.dev/v1`.
- Build the WordPress.org zip: `node build.mjs` → `dist/modelflare.zip`.

This version covers text generation. The WordPress.org listing text, FAQ and the external-services disclosure are in [`modelflare/readme.txt`](modelflare/readme.txt).

MIT © Havenbyte LLC
