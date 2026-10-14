=== Modelflare AI Provider ===
Contributors: modelflare
Tags: ai, llm, openai, claude, gemini
Requires at least: 7.0
Tested up to: 7.0
Requires PHP: 8.0
Stable tag: 0.1.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Adds Modelflare to the WordPress AI Client: one Smart API Key for every text model available to your account.

== Description ==

Modelflare is an OpenAI-compatible AI API gateway. This plugin registers Modelflare as a provider for the WordPress 7.0 AI Client, so plugins built on the AI Client can use GPT, Claude, Gemini and the other text models available to your Modelflare account.

* One Smart API Key for every model available to your account; new models work without editing the key.
* The model list is read from your key's `GET /v1/models`.
* Global (`https://modelflare.dev/v1`) or China (`https://origin.modelflare.dev/v1`) endpoint.
* Routing across groups, fallback and the routing strategy are handled by the Smart API Key on the server.

Get a Smart API Key: [sign up](https://modelflare.dev/sign-up?utm_source=wordpress&utm_medium=plugin&utm_campaign=integrations), then Console → API Keys → Create Smart API Key.

== Installation ==

1. Install and activate the plugin.
2. Open Settings → Connectors and enter your Modelflare Smart API Key.
3. Optional: choose the China endpoint under Settings → Modelflare.

== Frequently Asked Questions ==

= Which models can I use? =

Every text model your key lists at `GET /v1/models`. A Smart API Key covers the public groups and the groups unlocked on your account; a regular key covers only its own group.

= Where do I see usage and cost? =

Requests are billed by the group that served them. See https://modelflare.dev/usage-logs.

== External services ==

This plugin connects to the Modelflare API to list models and to generate text when a site feature built on the WordPress AI Client asks for it. It sends the prompt and generation options of each request, together with your Modelflare API key, to `https://modelflare.dev/v1` or `https://origin.modelflare.dev/v1` (as configured), or to the custom base URL you set. Nothing is sent until you add an API key.

The service is provided by Havenbyte LLC: [Terms of Service](https://modelflare.dev/terms), [Privacy Policy](https://modelflare.dev/privacy-policy).

== Changelog ==

= 0.1.0 =
* Modelflare provider for the WordPress AI Client with text generation.
