function convert(mode) {
    const input = document.getElementById('inputText').value;
    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ input, mode })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('outputText').value = data.result;

        // Save history in localStorage
        let history = JSON.parse(localStorage.getItem('history')) || {
            textToCode: [],
            codeToText: []
        };

        if (mode === 'encrypt') {
            history.textToCode.unshift({ input, output: data.result });
        } else {
            history.codeToText.unshift({ input, output: data.result });
        }

        localStorage.setItem('history', JSON.stringify(history));
    });
}

function clearFields() {
    document.getElementById('inputText').value = '';
    document.getElementById('outputText').value = '';
}

function copyOutput() {
    const text = document.getElementById('outputText');
    text.select();
    document.execCommand('copy');
}

function toggleHistory(type) {
    const historyDiv = document.getElementById('historyDisplay');
    const history = JSON.parse(localStorage.getItem('history')) || {
        textToCode: [],
        codeToText: []
    };

    const selected = history[type];
    historyDiv.innerHTML = `<h3>${type === 'textToCode' ? 'Text ➜ Code' : 'Code ➜ Text'} History</h3>`;
    selected.forEach(item => {
        historyDiv.innerHTML += `<p><strong>Input:</strong> ${item.input}<br><strong>Output:</strong> ${item.output}</p><hr>`;
    });

    historyDiv.style.display = 'block';
}

function clearHistory() {
    localStorage.removeItem('history');
    document.getElementById('historyDisplay').style.display = 'none';
}

// Matrix Animation
const canvas = document.getElementById('matrixCanvas');
const ctx = canvas.getContext('2d');
canvas.height = window.innerHeight;
canvas.width = window.innerWidth;
let columns = canvas.width / 20;
let drops = [];
for (let x = 0; x < columns; x++) drops[x] = 1;

function drawMatrix() {
    ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#0F0';
    ctx.font = '15px monospace';
    for (let i = 0; i < drops.length; i++) {
        let text = String.fromCharCode(0x30A0 + Math.random() * 96);
        ctx.fillText(text, i * 20, drops[i] * 20);
        drops[i]++;
        if (drops[i] * 20 > canvas.height && Math.random() > 0.975) {
            drops[i] = 0;
        }
    }
}

setInterval(drawMatrix, 33);
