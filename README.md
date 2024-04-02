# AI弁護士Chatbot组件
在这个分支中，创建了一个可以嵌入任何网站的聊天机器人小部件

## 应用
只需将这段代码↓放入任何网站的"head"标签中。
```
    <script>
    (function(w, d, s, o, f, js, fjs) {
        w['Chatbot'] = o;
        w[o] = w[o] || function() {
            (w[o].q = w[o].q || []).push(arguments)
        };
        js = d.createElement(s), fjs = d.getElementsByTagName(s)[0];
        js.id = o;
        js.src = f;
        js.dataset.botkey = 'xxxxxxxx';
        js.async = 1;
        fjs.parentNode.insertBefore(js, fjs);
    }(window, document, 'script', 'vf', 'http://xxxxxx/js/chatbot.js'));
</script>
```

## 配置
1.嵌入的网站的script代码中<br>
`js.dataset.botkey = 'xxxxxxxx';` 后端通过"botkey"认证后，方可进行提问回答。 <br>
`http://xxxxxx/js/chatbot.js` 这个是chatbot.js文件存放的路径。根据部署所在的服务器设定。 <br>
2.chatbot.js有一个聊天用的接口<br>
chatbot.js文件位于"public/js/chatbot.js",在chatbot.js里面的281行<br>
```
        const API_URL = "http://localhost.openai-legal.com/api/chatbot?question=" + userMessage + "&chatModel=4.0&botkey="+botkey;
```
