document.addEventListener("DOMContentLoaded", () => {
    const button = document.querySelector("button[value='Submit']");
    const result = document.querySelector("#result");

    button.addEventListener("click", () => {
        const role = document.querySelector("#role").value;
        const audience = document.querySelector("#target_audience").value;
        const style = document.querySelector("#write_style").value;
        const task = document.querySelector("#text").value;
        const format = document.querySelector("#format").value;
        const temperature = document.querySelector("#temperature").value;

        result.value = [
            `Du bist nun ein ${role}.`,
            `Deine Zielgruppe ist: ${audience}.`,
            `Schreibe deine Antwort in folgendem Schreibstil: ${style}.`,
            `Deine Aufgabe ist die Folgende: ${task}`,
            `Gib die Antwort als ${format} aus.`,
            `Nutze temperature=${temperature}.`
        ].join("\n");
    });
});
