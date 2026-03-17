const askButton = document.getElementById('askButton');
const responseArea = document.getElementById('responseArea');

askButton.addEventListener('click', async () => {
    const question = document.getElementById('questionInput').value;
    responseArea.innerText = "Thinking...";

    try {
        // The URL of the actual AI service you are trying to reach
        const apiUrl = 'https://api.groq.com/openai/v1/chat/completions'; 

        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // This is where your API key goes! 
                'Authorization': 'Bearer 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'
            },
            body: JSON.stringify({
                model: "llama3-8b-8192", // Specify the model you want to use
                messages: [
                    {
                        role: "user",
                        content: question
                    }
                ]
            })
        });

        const data = await response.json();
        // Extract token usage
        const inboundTokens = data.usage?.prompt_tokens || 0;
        const outboundTokens = data.usage?.completion_tokens || 0;
        const totalTokens = data.usage?.total_tokens || 0;

        // Display tokens
        document.getElementById('inboundTokens').innerText = inboundTokens;
        document.getElementById('outboundTokens').innerText = outboundTokens;
        document.getElementById('totalTokens').innerText = totalTokens;

        // Display the result (Adjust this path based on the API's exact JSON structure)
        if (data.choices && data.choices.length > 0) {
            responseArea.innerText = data.choices[0].message.content;
        } else {
            responseArea.innerText = "Error: Unexpected response format.";
            console.log(data); // Log the data to see what went wrong
        }

    } catch (error) {
        console.error("Error:", error);
        responseArea.innerText = "Failed to connect to the API. Check your console.";
    }
});