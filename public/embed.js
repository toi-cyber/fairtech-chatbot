window.onload = function () {
  (function () {
    const { bot_url } = window.botVar;
    // 创建一个容器来包含 iframe 和关闭按钮
    var container = document.createElement("div");
    container.style.position = "fixed";
    container.style.bottom = "0";
    container.style.right = "0";
    container.style.width = "400px";
    container.style.height = "600px";
    container.style.border = "1px solid #ddd";
    container.style.borderRadius = "10px";
    container.style.boxShadow = "0 0 10px rgba(0,0,0,0.1)";
    container.style.zIndex = "1000";
    container.style.display = "none"; // 默认隐藏
    container.style.backgroundColor = "white"; // 确保背景颜色

    // 创建一个 iframe 元素
    var iframe = document.createElement("iframe");
    iframe.src = bot_url+"/chatbot"; // 替换为您实际的聊天页面 URL
    iframe.style.width = "100%";
    iframe.style.height = "100%";
    iframe.style.border = "none";
    iframe.style.borderRadius = "10px";

    // 创建关闭按钮
    const closeIconUrl = bot_url+ '/icons/close.png';
    var closeButton = document.createElement("div");
    closeButton.innerHTML = `<img src="${closeIconUrl}" alt="Close" style="width: 24px; height: 24px;" />`;;
    closeButton.style.position = "absolute";
    closeButton.style.top = "10px";
    closeButton.style.left = "10px";

    closeButton.style.color = "white";
    closeButton.style.padding = "5px";
    closeButton.style.cursor = "pointer";
    closeButton.style.zIndex = "1001";
    closeButton.onclick = function () {
      container.style.display = "none";
      button.style.display = "flex"; // 显示图标按钮
    };

    // 将 iframe 和关闭按钮添加到容器中
    container.appendChild(closeButton);
    container.appendChild(iframe);

    // 创建一个按钮来控制 iframe 的显示和隐藏
    const iconUrl = bot_url+ '/icons/fufu.png';
    var button = document.createElement("div");
    button.innerHTML =
      `<img src="${iconUrl}" alt="Chat" style="width: 50px; height: 50px;" />`;
    button.style.position = "fixed";
    button.style.bottom = "20px";
    button.style.right = "20px";
    button.style.width = "50px";
    button.style.height = "50px";
    button.style.backgroundColor = "#007bff";
    button.style.color = "white";
    button.style.padding = "0px";
    button.style.borderRadius = "50%";
    button.style.cursor = "pointer";
    button.style.zIndex = "1001";
    button.style.display = "flex";
    button.style.justifyContent = "center";
    button.style.alignItems = "center";
    button.style.boxShadow = "0 0 10px rgba(0,0,0,0.1)";
    button.style.overflow = "hidden";

    // 为按钮添加点击事件
    button.onclick = function () {
      container.style.display = "block";
      button.style.display = "none"; // 隐藏图标按钮
    };

    // 将容器和按钮添加到页面中
    document.body.appendChild(container);
    document.body.appendChild(button);
  })();
};
