async function getData(formElement) {
    try {
        const formData = new FormData(formElement);
        const response = await fetch(formElement.action, {
            method: "POST",
            body: formData,
        });
        if (!response.ok) {
            throw new Error(`Response status: ${response.status}`);
        }
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        const stream = response.body.pipeThrough(new TextDecoderStream());
        let resultText = "";
        for await (const value of stream) {
            resultText += value;
        }
        const output = document.createElement("p");
        output.innerText = resultText;
        formElement.appendChild(output);
    } catch (e) {
        console.error(e);
    }
}

async function getLink(linkElement) {
    try {
        const response = await fetch(linkElement.href);
        if (!response.ok) {
            throw new Error(`Response status: ${response.status}`);
        }
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        const stream = response.body.pipeThrough(new TextDecoderStream());
        let resultText = "";
        for await (const value of stream) {
            resultText += value;
        }
        const output = document.createElement("p");
        output.innerText = resultText;
        linkElement.after(output);
    } catch (e) {
        console.error(e);
    }
}