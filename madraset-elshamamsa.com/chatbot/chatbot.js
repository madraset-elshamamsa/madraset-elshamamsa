if (!window.__chatbotInitialized &&
    document.querySelector(".chatbot-toggler") &&
    document.querySelector(".chatbot") &&
    document.querySelector(".close-btn") &&
    document.querySelector(".chatbox") &&
    document.querySelector(".chat-input textarea") &&
    document.querySelector(".chat-input span")) {
    window.__chatbotInitialized = true;

    const chatbotToggler = document.querySelector(".chatbot-toggler");
    const chatbot = document.querySelector(".chatbot");
    const closeBtn = document.querySelector(".close-btn");
    const chatbox = document.querySelector(".chatbox");
    const chatInput = document.querySelector(".chat-input textarea");
    const sendChatBtn = document.querySelector(".chat-input span");
    const zicoAvatarUrl = "https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarSmall.png";

    const pageLink = document.querySelector(".chatbot-page-link");

    document.body.append(chatbotToggler, chatbot);
    if (pageLink) chatbotToggler.before(pageLink);

    let userMessage = null;
    let userChoiceId = 0;
    let currentState = 0;
    let bIsFirstInteraction = 1;
    const inputInitHeight = chatInput.scrollHeight;

    const createChatLi = (message, className) => {
        const chatLi = document.createElement("li");
        chatLi.classList.add("chat", className);
        chatLi.innerHTML = className === "outgoing"
            ? "<p></p>"
            : `<p></p><img class="chatbot-zico-avatar" src="${zicoAvatarUrl}" width="36" height="36" alt="" loading="lazy">`;
        chatLi.querySelector("p").innerHTML = message;
        return chatLi;
    };

    const generateResponse = (chatElement) => {
        $.ajax({
            url: "/chatbot/chatbot.php",
            type: "POST",
            data: { userMessage, userChoiceId, currentState },
            cache: false,
            success(data) {
                if (!data.code) return;

                if (data.next_url === "") {
                    currentState = data.ChatbotState;
                    chatElement.querySelector("p").innerHTML = data.message;
                    chatbox.scrollTo(0, chatbox.scrollHeight);

                    if (bIsFirstInteraction) {
                        bIsFirstInteraction = false;
                    } else {
                        new Audio("https://assets.madraset-elshamamsa.com/audio/General/BotMessage.mp3").play();
                    }
                } else {
                    window.location.href = data.next_url;
                }
            }
        });
    };

    const handleUserChoice = (userChId, userChText) => {
        const choiceContainer = document.activeElement?.closest(".incoming p");
        if (choiceContainer) {
            for (const child of choiceContainer.children) {
                child.classList.add("disabled");
            }
        }

        userChoiceId = userChId;
        userMessage = userChText;
        handleChat();
    };

    const handleChat = () => {
        if (!userMessage && !userChoiceId) return;

        new Audio("https://assets.madraset-elshamamsa.com/audio/General/UserMessage.mp3").play();
        chatInput.value = "";
        chatInput.style.height = `${inputInitHeight}px`;

        chatbox.appendChild(createChatLi(userMessage, "outgoing"));
        chatbox.scrollTo(0, chatbox.scrollHeight);

        const incomingChatLi = createChatLi("<i class='fa-solid fa-comment-dots'></i>", "incoming");
        chatbox.appendChild(incomingChatLi);
        chatbox.scrollTo(0, chatbox.scrollHeight);
        setTimeout(() => generateResponse(incomingChatLi), 1000);
    };

    const createInitialMessage = () => {
        const incomingChatLi = createChatLi("<i class='fa-solid fa-comment-dots'></i>", "incoming");
        chatbox.appendChild(incomingChatLi);
        chatbox.scrollTo(0, chatbox.scrollHeight);
        setTimeout(() => generateResponse(incomingChatLi), 600);
    };

    const setChatbotOpen = (isOpen) => {
        document.body.classList.toggle("show-chatbot", isOpen);
        chatbotToggler.setAttribute("aria-expanded", String(isOpen));
    };

    const closeChatbot = () => {
        setChatbotOpen(false);
    };

    window.closeChatbot = closeChatbot;
    window.handleUserChoice = handleUserChoice;

    chatInput.addEventListener("input", () => {
        chatInput.style.height = `${inputInitHeight}px`;
        chatInput.style.height = `${chatInput.scrollHeight}px`;
    });

    chatInput.addEventListener("keydown", (e) => {
        if (e.key === "Enter" && !e.shiftKey && window.innerWidth > 800) {
            e.preventDefault();
            handleChat();
        }
    });

    sendChatBtn.addEventListener("click", handleChat);
    closeBtn.addEventListener("click", closeChatbot);
    chatbotToggler.addEventListener("click", () => {
        setChatbotOpen(!document.body.classList.contains("show-chatbot"));
    });
    setChatbotOpen(document.body.classList.contains("show-chatbot"));
    createInitialMessage();
}