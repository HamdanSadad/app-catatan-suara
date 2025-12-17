const micBtn = document.getElementById("micBtn");
const result = document.getElementById("result");
const statusText = document.getElementById("status");

let recognition;
let isRecording = false;

// cek support browser
if ("webkitSpeechRecognition" in window || "SpeechRecognition" in window) {
    const SpeechRecognition =
        window.SpeechRecognition || window.webkitSpeechRecognition;

    recognition = new SpeechRecognition();
    recognition.lang = "id-ID";
    recognition.continuous = true;
    recognition.interimResults = true;

    recognition.onresult = (event) => {
        let transcript = "";
        for (let i = event.resultIndex; i < event.results.length; i++) {
            transcript += event.results[i][0].transcript;
        }
        result.value = transcript;
    };

    recognition.onend = () => {
        if (isRecording) recognition.start();
    };
} else {
    alert("Browser tidak mendukung Speech Recognition");
}

// tombol mic
micBtn.addEventListener("click", () => {
    if (!recognition) return;

    if (!isRecording) {
        recognition.start();
        isRecording = true;
        statusText.textContent = "Sedang merekam...";
        micBtn.classList.remove("btn-danger");
        micBtn.classList.add("btn-success");
    } else {
        recognition.stop();
        isRecording = false;
        statusText.textContent = "Rekaman dihentikan";
        micBtn.classList.remove("btn-success");
        micBtn.classList.add("btn-danger");
    }
});
