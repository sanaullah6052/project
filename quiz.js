// QuizMaster Pro - Main Quiz Engine

let currentQ = 0;
let score = 0;
let answered = [];
let timerInterval;
let timeLeft;
let quizQuestions = [];
let quizLevel = '';
let nextPage = '';
let selectedOption = null;

function initQuiz(questions, level, next, time) {
    quizQuestions = questions;
    quizLevel = level;
    nextPage = next;
    timeLeft = time;
    answered = new Array(questions.length).fill(null);

    createParticles();
    renderDots();
    loadQuestion(0);
    startTimer();
}

function createParticles() {
    const container = document.getElementById('particles');
    if (!container) return;
    for (let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.cssText = `
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            width: ${Math.random() * 6 + 3}px;
            height: ${Math.random() * 6 + 3}px;
            animation-delay: ${Math.random() * 6}s;
            animation-duration: ${Math.random() * 4 + 4}s;
        `;
        container.appendChild(p);
    }
}

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timeLeft--;
        updateTimerDisplay();
        if (timeLeft <= 10) {
            document.getElementById('timerBox').classList.add('timer-danger');
        }
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            autoSubmit();
        }
    }, 1000);
}

function updateTimerDisplay() {
    const mins = Math.floor(timeLeft / 60).toString().padStart(2, '0');
    const secs = (timeLeft % 60).toString().padStart(2, '0');
    document.getElementById('timer').textContent = `${mins}:${secs}`;
}

function autoSubmit() {
    document.getElementById('feedback').textContent = "⏰ Waqt khatam! Agle level par ja rahe hain...";
    document.getElementById('feedback').style.color = '#ff6b6b';
    setTimeout(() => submitAndGo(), 2000);
}

function loadQuestion(index) {
    currentQ = index;
    const q = quizQuestions[index];
    selectedOption = null;

    // Animate out/in
    const card = document.getElementById('questionCard');
    card.style.animation = 'none';
    card.offsetHeight; // reflow
    card.style.animation = 'slideIn 0.4s ease';

    document.getElementById('qNumber').textContent = `Q.${index + 1}`;
    document.getElementById('questionText').textContent = q.q;
    document.getElementById('feedback').textContent = '';

    const grid = document.getElementById('optionsGrid');
    grid.innerHTML = '';

    const labels = ['A', 'B', 'C', 'D'];
    q.opts.forEach((opt, i) => {
        const btn = document.createElement('button');
        btn.className = 'option-btn';
        btn.innerHTML = `<span class="opt-label">${labels[i]}</span><span class="opt-text">${opt}</span>`;

        if (answered[index] !== null) {
            btn.disabled = true;
            if (i === q.ans) btn.classList.add('correct');
            else if (i === answered[index]) btn.classList.add('wrong');
        } else {
            btn.onclick = () => selectOption(i, btn);
        }
        grid.appendChild(btn);
    });

    // Progress
    const prog = ((index) / quizQuestions.length) * 100;
    document.getElementById('progressFill').style.width = prog + '%';
    document.getElementById('progressText').textContent = `Question ${index + 1} / ${quizQuestions.length}`;

    // Next button
    const nextBtn = document.getElementById('nextBtn');
    nextBtn.disabled = answered[index] === null;

    updateDots();
}

function selectOption(optIndex, btn) {
    if (answered[currentQ] !== null) return;

    selectedOption = optIndex;
    const q = quizQuestions[currentQ];
    answered[currentQ] = optIndex;

    const allBtns = document.querySelectorAll('.option-btn');
    allBtns.forEach(b => b.disabled = true);

    if (optIndex === q.ans) {
        btn.classList.add('correct');
        score++;
        document.getElementById('feedback').innerHTML = '✅ <span style="color:#4CAF50">Bilkul Sahi!</span>';
    } else {
        btn.classList.add('wrong');
        allBtns[q.ans].classList.add('correct');
        document.getElementById('feedback').innerHTML = '❌ <span style="color:#FF5252">Galat! Sahi jawab highlight hai.</span>';
    }

    document.getElementById('nextBtn').disabled = false;
    updateDots();
}

function nextQuestion() {
    if (currentQ < quizQuestions.length - 1) {
        loadQuestion(currentQ + 1);
    } else {
        clearInterval(timerInterval);
        submitAndGo();
    }
}

function skipQuestion() {
    if (answered[currentQ] === null) {
        answered[currentQ] = -1;
    }
    if (currentQ < quizQuestions.length - 1) {
        loadQuestion(currentQ + 1);
    } else {
        clearInterval(timerInterval);
        submitAndGo();
    }
}

function submitAndGo() {
    // Show loading overlay
    document.body.insertAdjacentHTML('beforeend', `
        <div class="loading-overlay" id="loadingOverlay">
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <p>Result calculate ho raha hai...</p>
            </div>
        </div>
    `);

    // POST score to next page
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = nextPage;

    const scoreInput = document.createElement('input');
    scoreInput.type = 'hidden';
    scoreInput.name = 'score';
    scoreInput.value = score;

    form.appendChild(scoreInput);
    document.body.appendChild(form);
    setTimeout(() => form.submit(), 1200);
}

function renderDots() {
    const container = document.getElementById('questionDots');
    container.innerHTML = '';
    quizQuestions.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.className = 'q-dot';
        dot.id = `dot-${i}`;
        dot.onclick = () => loadQuestion(i);
        container.appendChild(dot);
    });
}

function updateDots() {
    quizQuestions.forEach((_, i) => {
        const dot = document.getElementById(`dot-${i}`);
        if (!dot) return;
        dot.className = 'q-dot';
        if (i === currentQ) dot.classList.add('dot-active');
        else if (answered[i] !== null && answered[i] !== -1) {
            dot.classList.add(answered[i] === quizQuestions[i].ans ? 'dot-correct' : 'dot-wrong');
        } else if (answered[i] === -1) {
            dot.classList.add('dot-skipped');
        }
    });
}
