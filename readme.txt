=== Chatmator ===
Contributors: sandror
Tags: live chat, chat, ai chatbot, customer support, chat widget
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Free live chat with an AI assistant that answers visitors, asks your team when it doesn't know, and learns the answer.

== Description ==

Chatmator adds a fast, friendly chat bubble to every page of your WordPress site. Visitors message you, and you reply in real time from the Chatmator dashboard or the Chatmator app for iPhone and Android.

Can't watch the chat all day? Switch on the AI assistant. It answers routine questions (prices, delivery, opening hours, returns) using only what you've told it.

When a visitor asks something it doesn't know, it doesn't guess. It tells the visitor it's checking with a teammate, keeps the chat going, and notifies your team. Answer once from the dashboard or the app: the AI passes your answer on to the visitor and remembers it, so the next visitor who asks gets it instantly.

When a person is really needed (the visitor asks for one, is upset, or it's about refunds or payments), the AI hands the chat to your team with a short summary and asks the visitor for an email or phone number, so you can reach them.

= Features =

* **Real-time live chat** with typing indicators and full chat history.
* **AI assistant** that replies instantly from your own knowledge, asks your team when it doesn't know, and learns each answer.
* **A real person when it matters**: refunds, complaints, or a visitor who asks for someone go straight to your team.
* **Mobile apps** for iPhone and Android, with push notifications, so you never miss a chat.
* **Shared team inbox**: assign chats, add internal notes, saved replies and tags.
* **Never lose a lead**: when nobody's available, visitors leave their email or phone number.
* **Your look**: colour, title, greeting, logo and launcher position.
* **Lightweight**: one small script (about 3 KB compressed) that loads asynchronously, so your site stays fast.
* **Works with caching plugins**: page caches are cleared automatically when you set up or change the chat (LiteSpeed Cache, WP Rocket, W3 Total Cache, WP Super Cache, SiteGround Optimizer, Breeze, WP-Optimize, Autoptimize).
* **Logged-in users** (optional): your WordPress users see the same conversations on every device.

= Free plan =

The free plan includes unlimited conversations and messages, 50 AI replies a month, one website and two team members. Paid plans add more websites, team members and AI replies, and remove the "Powered by Chatmator" line. Everything in this plugin works on every plan. See [pricing](https://chatmator.com/#pricing).

= How it works =

This plugin connects your site to the Chatmator service, which runs the chat: it stores conversations, delivers messages to your team and generates AI replies. You need a free Chatmator account. See "External services" below for exactly what is sent and when.

== Installation ==

1. Install and activate the plugin (Plugins → Add New → search for "Chatmator").
2. Create a free account at [app.chatmator.com](https://app.chatmator.com/) and add your website.
3. Open your website's **Install** tab in Chatmator and copy its **Site ID**.
4. In WordPress, go to **Settings → Chatmator**, paste the Site ID and click **Save Changes**.

The chat bubble now appears on your site. Reply from [app.chatmator.com](https://app.chatmator.com/) or the Chatmator mobile app.

Tip: the Install tab in Chatmator can also give you a copy of this plugin with your Site ID already filled in.

== Frequently Asked Questions ==

= Do I need a Chatmator account? =

Yes. The chat runs on the Chatmator service, which stores conversations and delivers them to you and your team. The account is free, with no credit card needed.

= Is it free? =

Yes. The free plan has no time limit and no cap on conversations or messages. Paid plans are optional.

= The chat bubble doesn't show =

Check that the Site ID is saved under Settings → Chatmator and that "Show chat widget" is ticked. If you use a JavaScript optimisation plugin, exclude "widget.js" from combining or deferring, then clear its cache.

= Will it slow down my site? =

No. The plugin adds one small script (about 3 KB compressed) that loads asynchronously in the footer, after your page content.

= Does the AI make things up? =

It's instructed to answer only from the knowledge you provide. When it doesn't know, it asks your team instead of guessing. Visitors always see that they're talking to an AI, and asking for a person brings in your team.

= How does the AI learn new answers? =

When it asks your team a question, a teammate answers it once in Chatmator. The question and answer are added to the AI's knowledge, so it answers the next visitor straight away. See [how the AI assistant works](https://chatmator.com/docs/ai-assistant).

= Where can I reply to chats? =

In the Chatmator dashboard at app.chatmator.com, or in the Chatmator app for iPhone and Android.

== External services ==

This plugin relies on Chatmator (https://chatmator.com), a third-party live chat service operated by Sandror Technologies OPC Private Limited. Without it, the chat cannot work.

**What is loaded:** when a Site ID is set and the widget is turned on, every front-end page of your site loads the chat widget script from https://app.chatmator.com/widget/widget.js. No script is loaded in the WordPress admin area, and nothing is loaded before you add a Site ID.

**What is sent, and when:**

* When a page loads: your Site ID, so the right chat is shown.
* When a visitor opens the chat or sends a message: their messages and any files they attach, the name, email address or phone number they choose to give, and visit details (the page they're on, recent pages viewed, browser, device and approximate country).
* Only if you set the optional identity secret, for logged-in WordPress users: their WordPress user ID, email address and display name, plus a signature computed on your server so Chatmator can verify them. The secret itself is never sent.
* Only if you switch on the AI assistant in your Chatmator account: the visitor's recent messages in that conversation are sent to Chatmator's AI providers to generate a reply.

The widget stores an anonymous visitor identifier and the last few pages viewed in the visitor's browser, so they can continue their conversations.

* Chatmator Terms of Service: https://chatmator.com/terms
* Chatmator Privacy Policy: https://chatmator.com/privacy

== Screenshots ==

1. The chat bubble and chat window on your website.
2. How the AI assistant works: it answers, asks your team when it doesn't know, and learns the answer.
3. The Chatmator inbox, where your team replies and answers the AI's questions.
4. Reply from your phone with the Chatmator app for iPhone and Android.

== Changelog ==

= 1.2.0 =
* Works from the WordPress.org directory: just paste your Site ID; the widget address is filled in automatically.
* Setup steps on the settings page, and a reminder on the Plugins screen until the Site ID is set.
* Values built into a dashboard download are saved as settings, so updates keep them.
* Translation-ready strings.

= 1.1.1 =
* Clears page caches (LiteSpeed, WP Rocket, W3 Total Cache, WP Super Cache, SiteGround, Breeze, WP-Optimize, Autoptimize) when the plugin is activated or its settings change, so logged-out visitors see the widget straight away.

= 1.1.0 =
* Optional identity secret: logged-in users see the same chats on every device (Chatmator Pro).

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.0 =
Easier setup: only your Site ID is needed.
