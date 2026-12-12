<?php

session_start();

// Check whether the user has logged in
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font 1: Cinzel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&display=swap" rel="stylesheet">
    <!-- Font 2: Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <!-- Font 3: Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <!-- Defaults -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarot - Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-dashboard">
            <div class="space-waster">

            </div>

            <a class="title" href="index.php">Tarot Cards</a>

            <a href="logout.php">Logout</a>

        </div>
    </header>

    <main>
        <div class="empty-space">
            <section class="section-space">

                <h1>
                    Welcome,
                    <?php

                    echo htmlspecialchars(
                        $_SESSION["username"],
                        ENT_QUOTES,
                        "UTF-8"
                    );

                    ?>

                </h1>

                <br>

                <div>
                    <!-- Prompt Area -->
                    <div class="container dashboard-prompt" id="input-area">
                        <input class="font-for-prompts" type="text" id="user-input" placeholder="Type a message..."
                            onkeypress="if(event.key === 'Enter') sendMessage()">
                        <button class="btn font-for-prompts special-button" onclick="sendMessage()">Send</button>
                    </div>

                </div>

            </section>

            <section class="section-space">

                <!-- Answer area -->
                <div id="messages"></div>

            </section>

        </div>

    </main>

</body>

<script>
    async function sendMessage() {
        const input = document.getElementById('user-input');
        const msgText = input.value.trim();
        if (!msgText) return;
        input.value = '';
        document.getElementById('messages').innerHTML = '';


        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: msgText,
                    user_id: '<?php echo $_SESSION["user_id"]; ?>'
                })
            });

            const data = await response.json();

            if (data.error) {
                appendMessage('Error: ' + data.error, 'bot');
            } else {
                displayTarotCards(data.response);
            }
        } catch (err) {
            appendMessage('Error connecting to backend server.', 'bot');
        }
    }

    function displayTarotCards(response) {

        const container = document.getElementById('messages');

        let tarotData;

        try {
            tarotData = parseTarotResponse(response);
        } catch (error) {
            console.error('Parse failed:', error, response);
            appendMessage('Unable to read tarot response. Please try again.', 'bot');
            return;
        }

        if (!tarotData.cards || tarotData.cards.length !== 5) {
            appendMessage('The tarot reading did not return exactly five cards.', 'bot');
            return;
        }

        const reading = document.createElement('div');
        reading.className = 'msg bot tarot-reading';

        tarotData.cards.forEach((card, index) => {

            card.name = card.name.replace(/^\d+\s*-\s*/, ""); // Remove leading numbers and dashes

            const cardDiv = document.createElement('div');
            cardDiv.className = 'tarot-card container';

            // ---------- Image container ----------
            const imageBox = document.createElement('div');


            const cardImage = document.createElement('img');

            const imageName = card.name
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');

            cardImage.src = "http://localhost/GA/images/" + imageName + ".webp";
            cardImage.alt = card.name;
            cardImage.className = 'tarot-image';

            cardImage.onerror = function() {
                this.onerror = null;
                this.src = "images/img1.png";
            };

            imageBox.appendChild(cardImage);

            // ---------- Text container ----------
            const textBox = document.createElement('div');
            textBox.className = 'tarot-text-box';

            const cardTitle = document.createElement('h3');
            cardTitle.textContent = `${index + 1}. ${card.name}`;

            const cardMeaning = document.createElement('p');
            cardMeaning.textContent = card.meaning;

            textBox.appendChild(cardTitle);
            textBox.appendChild(cardMeaning);

            // ---------- Add both containers to the card ----------
            cardDiv.appendChild(cardImage);
            cardDiv.appendChild(textBox);
            reading.appendChild(cardDiv);

        });

        container.appendChild(reading);
        container.scrollTop = container.scrollHeight;
    }

    function parseTarotResponse(response) {
        if (typeof response === 'object' && response !== null) return response;

        const text = String(response)
            .replace(/<think>[\s\S]*?<\/think>/gi, '')
            .replace(/```json|```/gi, '')
            .trim();

        const start = text.indexOf('{');
        if (start === -1) throw new Error('No JSON object found');

        let depth = 0;
        let inString = false;
        let escaped = false;

        for (let i = start; i < text.length; i++) {
            const ch = text[i];

            if (inString) {
                if (escaped) escaped = false;
                else if (ch === '\\') escaped = true;
                else if (ch === '"') inString = false;
                continue;
            }

            if (ch === '"') inString = true;
            else if (ch === '{') depth++;
            else if (ch === '}') {
                depth--;
                if (depth === 0) {
                    return JSON.parse(text.slice(start, i + 1));
                }
            }
        }

        throw new Error('Unbalanced JSON');
    }

    function appendMessage(text, sender) {
        const container = document.getElementById('messages');
        const div = document.createElement('div');
        div.className = `msg ${sender}`;
        div.innerText = text;
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }
</script>

<footer class="site-footer">
    <div class="container footer-grid">

        <p>&copy; 2026 TUNGTUNGTUNGTUNGSAHUR</p>

    </div>
</footer>

</html>