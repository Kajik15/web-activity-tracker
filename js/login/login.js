document.addEventListener("DOMContentLoaded", () => {

    async function getData(formElement) {
        try {
            const formData = new FormData(formElement);

            const response = await fetch("back.php", {
                method: "POST",
                body: formData,
            });

            if (!response.ok) {
                throw new Error(`Response status: ${response.status}`);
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

    const form = document.querySelector(".form");
    if (form) {
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            getData(form);
        });
    }
});
