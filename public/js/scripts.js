document.addEventListener("DOMContentLoaded", () => {
    const button = document.querySelector("button[value='Submit']");
    const result = document.querySelector("#result");

    button.addEventListener("click", (event) => {
        event.preventDefault();

        const role = document.querySelector("#role").value;
        const audience = document.querySelector("#target_audience").value;
        const style = document.querySelector("#write_style").value;
        const task = document.querySelector("#text").value;
        const format = document.querySelector("#format").value;
        const temperature = document.querySelector("#temperature").value;
        const whateverString = "[EGAL]";

        const parts = [
            role !== whateverString        ? `Du bist nun ein ${role}.` : null,
            audience !== whateverString    ? `Deine Zielgruppe ist: ${audience}.` : null,
            style !== whateverString       ? `Schreibe deine Antwort in folgendem Schreibstil: ${style}.` : null,
            task !== whateverString        ? `Deine Aufgabe ist die Folgende: ${task}` : null,
            format !== whateverString      ? `Gib die Antwort als ${format} aus.` : null,
            temperature !== whateverString ? `Nutze temperature=${temperature}.` : null
        ];

        result.value = parts.filter(Boolean).join("\n\n");
    });
});
