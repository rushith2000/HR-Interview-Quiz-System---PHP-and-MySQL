<?php
include('db.php');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Smart Interview System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg-primary: #0b1220;
    --bg-panel: rgba(255, 255, 255, 0.95);
    --text-primary: #121620;
    --text-secondary: #525f7f;
    --accent: #4d8cff;
    --accent-dark: #2763d0;
    --border: rgba(77, 140, 255, 0.18);
    --shadow: 0 20px 40px rgba(7, 20, 45, 0.25);
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Noto Sans Sinhala', 'Iskoola Pota', 'Segoe UI', sans-serif;
    background: radial-gradient(circle at top, rgba(77, 140, 255, 0.2), transparent 28%),
                radial-gradient(circle at bottom left, rgba(89, 160, 255, 0.16), transparent 28%),
                linear-gradient(180deg, #09101d 0%, #111824 46%, #0e1320 100%);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 24px;
}

.card {
    width: 100%;
    max-width: 520px;
    background: var(--bg-panel);
    color: var(--text-primary);
    border-radius: 28px;
    padding: 32px 28px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    backdrop-filter: blur(18px);
}

.card header {
    margin-bottom: 24px;
}

.card h1 {
    margin: 0 0 10px;
    font-size: 1.9rem;
    letter-spacing: -0.03em;
}

.card p.description {
    margin: 0;
    color: var(--text-secondary);
    line-height: 1.6;
}

#progress {
    font-size: 0.95rem;
    color: #5f7cb9;
    margin-bottom: 16px;
}

#question {
    font-size: 1.35rem;
    margin: 0 0 22px;
    line-height: 1.4;
}

#answers {
    display: grid;
    gap: 12px;
}

button.answer-btn {
    width: 100%;
    padding: 16px 18px;
    font-size: 1rem;
    font-weight: 600;
    color: white;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    border: none;
    border-radius: 16px;
    cursor: pointer;
    transition: transform 150ms ease, box-shadow 150ms ease, background 150ms ease;
    box-shadow: 0 18px 30px rgba(77, 140, 255, 0.2);
}

button.answer-btn:hover,
button.answer-btn:focus {
    transform: translateY(-1px);
    background: linear-gradient(135deg, #5f9dff, #2b74f2);
    box-shadow: 0 22px 40px rgba(77, 140, 255, 0.28);
}

button.answer-btn:active {
    transform: translateY(0);
}

@media (max-width: 480px) {
    .card {
        padding: 24px 20px;
    }

    #question {
        font-size: 1.15rem;
    }

    button.answer-btn {
        padding: 14px 16px;
    }
}
</style>
<link rel="stylesheet" href="assets/star-theme.css">

</head>

<body>

<div class="card">
    <header>
        <img class="card-logo" src="assets/star-logo.jpg" alt="STAR logo">
        <h1>STAR Interview</h1>
        <p class="description">Answer the questions to complete your interview selection. Your progress is shown on top.</p>
    </header>

    <p id="progress"></p>
    <h3 id="question"></h3>
    <div id="answers"></div>
</div>

<form id="form" method="POST" action="process.php" autocomplete="off">
    <input type="hidden" id="candidate_id" name="candidate_id" value="<?= isset($_GET['candidate_id']) ? (int)$_GET['candidate_id'] : 0 ?>">
</form>

<script>

// âœ… IMPORTANT VARIABLES
let score = 0;
let answers = {}; // store answers
const START_QUESTION = "q3";

// QUESTIONS
const quiz = {

q3: {
text:"ඔබ මීට පෙර රැකියාවක් කර තිබේද?",
options:[
{text:"ඔව්", score:10, next:"q4"},
{text:"නැහැ", score:0, next:"q2"}
]
},

q4: {
text:"ඔබට ගාමන්ට් ක්ෂේත්‍රයේ අත්දැකීම් තිබේද?",
options:[
{text:"ඔව්", score:10, next:"q5"},
{text:"නැහැ", score:5, next:"q5"}
]
},

q5: {
text:"පෙර රැකියාවෙන් ඉවත් වූ හේතුව කුමක්ද?",
options:[
{text:"වැටුප", score:3, next:"q2"},
{text:"පරිසරය", score:3, next:"q2"},
{text:"ෂිෆ්ට් කාලය", score:2, next:"q2"},
{text:"පහසුකම්", score:2, next:"q2"}
]
},

q2: {
text:"ඔබට මෙම රැකියාව අවශ්‍ය වන්නේ ඇයි?",
options:[
{text:"පවුලට සහාය", score:12, next:"q8"},
{text:"අධ්‍යාපනය", score:8, next:"q8"},
{text:"මුදල්", score:5, next:"q8"},
{text:"විදේශගත වීම", score:3, next:"q8"}
]
},

q8: {
text:"ඔබ මෙම ක්ෂේත්‍රය තෝරාගත්තේ ඇයි?",
options:[
{text:"වෘත්තීය වර්ධනය", score:10, next:"q13"},
{text:"ආදායම", score:5, next:"q13"}
]
},

q13: {
text:"ඔබ ගාමන්ට් රැකියාව තෝරාගත්තේ ඇයි?",
options:[
{text:"වෙනත් රැකියා නොතිබීම", score:2, next:"q9"},
{text:"මුදල්", score:5, next:"q9"},
{text:"උනන්දුව", score:8, next:"q9"}
]
},

q9: {
text:"ඔබ දැනට ඉගෙනුම ලබමින් සිටිනවාද?",
options:[
{text:"ඔව්", score:10, next:"q10"},
{text:"සැලසුම් කරමින් සිටිනවා", score:7, next:"q10"},
{text:"නැහැ", score:0, next:"q10"}
]
},

q10: {
text:"ඔබට ඇති අත්දැකීම් මොනවාද?",
options:[
{text:"සේවා අත්දැකීම්", score:10, next:"q11"},
{text:"පාඨමාලා", score:10, next:"q11"},
{text:"ස්වයං අධ්‍යයනය", score:5, next:"q11"},
{text:"නැහැ", score:0, next:"q11"}
]
},

q11: {
text:"වැඩිදුර අධ්‍යාපන ක්ෂේත්‍රය කුමක්ද?",
options:[
{text:"ගාමන්ට් සම්බන්ධ", score:10, next:"q12"},
{text:"වෙනත් ක්ෂේත්‍ර", score:5, next:"q12"}
]
},

q12: {
text:"ඔබ තෝරාගත් විෂය කුමක්ද?",
options:[
{text:"ෆැෂන්", score:10, next:"q6"},
{text:"තත්ත්ව පාලනය", score:10, next:"q6"},
{text:"කළමනාකරණය", score:10, next:"q6"},
{text:"වෙනත්", score:5, next:"q6"}
]
},

q6: {
text:"ඔබ මෙම ආයතනය තෝරාගත්තේ ඇයි?",
options:[
{text:"වැටුප", score:8, next:"q7"},
{text:"සේවක සැලකිල්ල", score:8, next:"q7"},
{text:"දවල් ෂිෆ්ට්", score:6, next:"q7"},
{text:"පහසුකම්", score:6, next:"q7"}
]
},

q7: {
text:"මෙම ප්‍රතිලාභ ගැන ඔබ දැනගත්තේ කෙසේද?",
options:[
{text:"සේවකයෙකුගෙන්", score:8, next:"q15"},
{text:"දුරකථනයෙන්", score:6, next:"q15"},
{text:"සංචාරයකදී", score:5, next:"q15"},
{text:"වෙනත්", score:3, next:"q15"}
]
},

q15: {
text:"ෂිෆ්ට් වල වැඩ කිරීමට ඔබට හැකිද?",
options:[
{text:"ඔව්", score:4, next:"q16"},
{text:"නැහැ", score:0, next:"q16"}
]
},

q16: {
text:"අතිකාල සේවය කිරීමට කැමතිද?",
options:[
{text:"ඔව්", score:4, next:"q17"},
{text:"සමහරවිට", score:2, next:"q17"},
{text:"නැහැ", score:0, next:"q17"}
]
},

q17: {
text:"ඉදිරිපත්වීමේ (Attendance) ගැටලු තිබේද?",
options:[
{text:"නැහැ", score:5, next:"q18"},
{text:"සමහරවිට", score:2, next:"q18"},
{text:"ඇත", score:0, next:"q18"}
]
},

q18: {
text:"කණ්ඩායම් වැඩ කිරීමට ඔබට හැකිද?",
options:[
{text:"ඔව්", score:4, next:"q19"},
{text:"නැහැ", score:0, next:"q19"}
]
},

q19: {
text:"පීඩනය යටතේ වැඩ කිරීමට ඔබට හැකිද?",
options:[
{text:"ඔව්", score:4, next:"q20"},
{text:"නැහැ", score:0, next:"q20"}
]
},

q20: {
text:"මෙම රැකියාව දිගටම කරගෙන යාමට බාධා තිබේද?",
options:[
{text:"නැහැ", score:5, next:"q14"},
{text:"ඇත", score:0, next:"q14"}
]
},

q14: {
text:"ඔබ කොපමණ කාලයක් සේවය කිරීමට බලාපොරොත්තු වෙනවාද?",
options:[
{text:"මාස 3", score:0, next:"q21"},
{text:"මාස 6", score:10, next:"q21"},
{text:"අවුරුදු 1", score:20, next:"q21"},
{text:"අවුරුදු 2කට වැඩි", score:25, next:"q21"}
]
},

q21: {
text:"ඔබට නියමිත ඉලක්කයක් ලබා දුන්නොත් එය ඉටු කිරීමට ඔබ කෙසේ ක්‍රියා කරන්නේද?",
options:[
{text:"සැලසුමක් හදාගෙන වැඩ කරනවා", score:5, next:"q22"},
{text:"කණ්ඩායම සමඟ සම්බන්ධීකරණයෙන් කරනවා", score:0, next:"q22"},
{text:"අතිකාල වැඩ කරලා කරනවා", score:0, next:"q22"}
]
},

q22: {
text:"වැඩ අතරතුර දෝෂයක් සිදුවුවහොත් ඔබ කරන්නේ කුමක්ද?",
options:[
{text:"අධීක්ෂකවරයාට කියනවා", score:0, next:"q23"},
{text:"නිවැරදි කිරීමට උත්සාහ කරනවා", score:10, next:"q23"},
{text:"අවධානය නොදක්වනවා", score:20, next:"q23"},
{text:"කණ්ඩායමට බෙදාහරිනවා", score:25, next:"q23"}
]
},

q23: {
text:"අධීක්ෂකවරයෙකු ඔබට පීඩනය දුන්නොත් ඔබ එය කෙසේ හසුරවන්නේද?",
options:[
{text:"සන්සුන්ව වැඩ කරනවා", score:0, next:"q24"},
{text:"පීඩනයට පත් වෙනවා", score:10, next:"q24"},
{text:"වාද කරනවා", score:20, next:"q24"},
{text:"අවධානය නොදක්වනවා", score:25, next:"q24"}
]
},

q24: {
text:"එකවර වැඩ කිහිපයක් ලැබුණොත් ඔබ ප්‍රමුඛතාවය තීරණය කරන්නේ කෙසේද?",
options:[
{text:"වැදගත්කම අනුව ප්‍රමුඛතාවය දෙනවා", score:0, next:"q25"},
{text:"එකින් එක කරගෙන යනවා", score:10, next:"q25"},
{text:"අවුල් වෙනවා", score:20, next:"q25"},
{text:"උදව් ඉල්ලනවා", score:25, next:"q25"}
]
},

q25: {
text:"ඔබට පැමිණීම (attendance) තබා ගැනීම කොච්චර වැදගත්ද?",
options:[
{text:"ඉතා වැදගත්", score:10, next:"q26"},
{text:"වැදගත්", score:7, next:"q26"},
{text:"සමහරවිට", score:4, next:"q26"},
{text:"වැදගත් නැහැ", score:0, next:"q26"}
]
},

q26: {
text:"කණ්ඩායමේ ගැටුමක් ඇතිවුණොත් ඔබ කෙසේ ප්‍රතිචාර දක්වන්නේද?",
options:[
{text:"විසඳීමට උත්සාහ කරනවා", score:10, next:"q27"},
{text:"මඟහැරෙනවා", score:3, next:"q27"},
{text:"අධීක්ෂකවරයාට කියනවා", score:8, next:"q27"},
{text:"ගැටුමට සෘජුවම එක්වෙනවා", score:0, next:"q27"}
]
},

q27: {
text:"නව කුසලතාවයක් ඉගෙනගැනීමට අවශ්‍ය වුණොත් ඔබ කෙසේ කරන්නේද?",
options:[
{text:"පුහුණුව හරහා", score:10, next:"q28"},
{text:"මාර්ගගත ඉගෙනුම හරහා", score:8, next:"q28"},
{text:"ජ්‍යෙෂ්ඨ සේවකයෙකු සමඟ", score:7, next:"q28"},
{text:"උනන්දුවක් නැහැ", score:0, next:"q28"}
]
},

q28: {
text:"එකම වැඩ නැවත නැවත කිරීම සිදු වුණොත් ඔබගේ ප්‍රතිචාරය කුමක්ද?",
options:[
{text:"ගැටලුවක් නැහැ", score:10, next:"q29"},
{text:"බෝරින් බවක් දැනෙනවා", score:5, next:"q29"},
{text:"වැරදි වෙන්න පුළුවන්", score:3, next:"q29"},
{text:"එවැනි වැඩ මඟහරිනවා", score:0, next:"q29"}
]
},

q29: {
text:"තත්ත්වය (quality) පවත්වා ගැනීම ගැන ඔබගේ අදහස කුමක්ද?",
options:[
{text:"ඉතා වැදගත්", score:10, next:"q30"},
{text:"වැදගත්", score:7, next:"q30"},
{text:"සමහරවිට", score:4, next:"q30"},
{text:"වැදගත් නැහැ", score:0, next:"q30"}
]
},

q30: {
text:"අහඹු ෂිෆ්ට් වෙනසක් දුන්නොත් ඔබ කෙසේ කරන්නේද?",
options:[
{text:"පිළිගන්නවා", score:10, next:"end"},
{text:"සලකා බලනවා", score:7, next:"end"},
{text:"ප්‍රතික්ෂේප කරනවා", score:0, next:"end"},
{text:"තත්වය අනුව", score:5, next:"end"}
]
},

};

const TOTAL_QUESTIONS = Object.keys(quiz).length;

const maxScoreCache = {};
const cp1252ReverseMap = {
    0x20AC: 0x80, 0x201A: 0x82, 0x0192: 0x83, 0x201E: 0x84, 0x2026: 0x85,
    0x2020: 0x86, 0x2021: 0x87, 0x02C6: 0x88, 0x2030: 0x89, 0x0160: 0x8A,
    0x2039: 0x8B, 0x0152: 0x8C, 0x017D: 0x8E, 0x2018: 0x91, 0x2019: 0x92,
    0x201C: 0x93, 0x201D: 0x94, 0x2022: 0x95, 0x2013: 0x96, 0x2014: 0x97,
    0x02DC: 0x98, 0x2122: 0x99, 0x0161: 0x9A, 0x203A: 0x9B, 0x0153: 0x9C,
    0x017E: 0x9E, 0x0178: 0x9F
};
const utf8Decoder = new TextDecoder("utf-8");

function repairMojibake(text) {
    if (typeof text !== "string" || !/[ÃÂà]/.test(text)) {
        return text;
    }

    const bytes = [];
    for (const ch of text) {
        const code = ch.codePointAt(0);
        if (code <= 0xFF) {
            bytes.push(code);
        } else if (cp1252ReverseMap[code] !== undefined) {
            bytes.push(cp1252ReverseMap[code]);
        } else {
            return text;
        }
    }

    const decoded = utf8Decoder.decode(new Uint8Array(bytes));
    return decoded.includes("�") ? text : decoded;
}

function getMaxScoreFrom(questionKey) {
    if (questionKey === "end" || !quiz[questionKey]) {
        return 0;
    }

    if (maxScoreCache[questionKey] !== undefined) {
        return maxScoreCache[questionKey];
    }

    let maxScore = 0;
    quiz[questionKey].options.forEach(option => {
        const pathScore = option.score + getMaxScoreFrom(option.next);
        if (pathScore > maxScore) {
            maxScore = pathScore;
        }
    });

    maxScoreCache[questionKey] = maxScore;
    return maxScore;
}

const MAX_POSSIBLE_SCORE = getMaxScoreFrom(START_QUESTION);

function getScoreOutOf100(rawScore) {
    if (MAX_POSSIBLE_SCORE <= 0) {
        return 0;
    }

    const normalized = Math.round((rawScore / MAX_POSSIBLE_SCORE) * 100);
    return Math.min(100, Math.max(0, normalized));
}

// LOAD QUESTION
function load(q){
let data = quiz[q];

if(!data){
submit();
return;
}

document.getElementById("question").innerText = repairMojibake(data.text);

// ðŸ‘‡ ADD THIS
let currentQuestionNumber = Object.keys(answers).length + 1;
if (currentQuestionNumber > TOTAL_QUESTIONS) {
    currentQuestionNumber = TOTAL_QUESTIONS;
}
document.getElementById("progress").innerText = "Question " + currentQuestionNumber + " of " + TOTAL_QUESTIONS + " (" + q + ")";

let html="";
data.options.forEach(opt=>{
const optionText = repairMojibake(opt.text);
html += `<button type="button" class="answer-btn" onclick="nextQ(${opt.score}, '${opt.next}', '${q}')">${optionText}</button>`;
});
document.getElementById("answers").innerHTML = html;
}

// NEXT
function nextQ(scoreValue, next, qKey){
    score += scoreValue;
    answers[qKey] = scoreValue;

    if(next=="end"){
        submit();
    } else {
        load(next);
    }
}

// SUBMIT (FIXED âœ…)
function submit(){
let f=document.getElementById("form");
let normalizedScore = getScoreOutOf100(score);
let candidateId = document.getElementById("candidate_id").value;

f.innerHTML = "";

let candidateIdInput=document.createElement("input");
candidateIdInput.type="hidden";
candidateIdInput.name="candidate_id";
candidateIdInput.value=candidateId;
f.appendChild(candidateIdInput);

// send score
let scoreInput=document.createElement("input");
scoreInput.type="hidden";
scoreInput.name="score";
scoreInput.value=normalizedScore;
f.appendChild(scoreInput);

// send raw score for debugging/reference (optional in backend)
let rawScoreInput=document.createElement("input");
rawScoreInput.type="hidden";
rawScoreInput.name="raw_score";
rawScoreInput.value=score;
f.appendChild(rawScoreInput);

// send ALL answers
for(let key in answers){
let input=document.createElement("input");
input.type="hidden";
input.name=key;
input.value=answers[key];
f.appendChild(input);
}

f.submit();
}

// START
load(START_QUESTION);

</script>

</body>
</html> 



