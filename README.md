# bot-app (chat-bot)

A chat bot

## Install the dependencies
```bash
yarn
# or
npm install
```

### Start the app in development mode (hot-code reloading, error reporting, etc.)
```bash
quasar dev
```

### Lint the files
```bash
yarn lint
# or
npm run lint
```

### Format the files
```bash
yarn format
# or
npm run format
```

### Build the app for production
```bash
quasar build
```
### Build the serve for production
```bash
quasar  serve dist/spa --history
```

### Embed the Chat Bot on Your Website

To embed the chat bot on your website, add the following script tag to your HTML file, replacing `YOUR_URL` with the actual URL where your chat bot is deployed:

```html
<script>
  (function() {window.botVar = {bot_url: 'http://YOUR_URL'};
    var script = document.createElement('script');
    script.src = window.botVar.bot_url+'/embed.js';
    document.head.appendChild(script);
  })();
</script>
```

### Customize the configuration
See [Configuring quasar.config.js](https://v2.quasar.dev/quasar-cli-vite/quasar-config-js).
