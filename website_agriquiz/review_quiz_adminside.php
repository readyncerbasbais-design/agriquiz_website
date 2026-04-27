<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review & Quiz – AgriQuiz</title>
    <link rel="stylesheet" href="css/review_quiz_adminside.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-seedling"></i></div>
        <h4>AgriQuiz</h4>
    </div>
    <nav>
        <a href="admin_dashboard.php"><i class="fas fa-home"></i> Home</a>
        <a href="admin_student_list.php"><i class="fas fa-users"></i> Student List</a>
        <a href="admin_preboard_records.php"><i class="fas fa-clipboard-check"></i> Preboard Records</a>
        <a href="review_quiz_adminside.php" class="active"><i class="fas fa-book"></i> Review &amp; Quiz</a>
        <a href="admin_analytics.php"><i class="fas fa-chart-line"></i> Performance</a>
    </nav>
</div>

<div class="topbar">
    <div class="topbar-left">
        <button class="btn-hamburger" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-title"><i class="fas fa-book-open"></i> Review &amp; Quiz</div>
    </div>
    <div class="topbar-right">
        <a href="profile.php" class="btn-profile"><i class="fas fa-user-circle"></i> <span class="btn-label">Profile</span></a>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> <span class="btn-label">Logout</span></a>
    </div>
</div>

<div class="content">
    <div class="tab-bar">
        <button class="tab-btn active" onclick="switchTab('import')" id="tabImport"><i class="fas fa-upload"></i> Create Quiz</button>
        <button class="tab-btn" onclick="switchTab('reviewer')" id="tabReviewer"><i class="fas fa-file-alt"></i> Create Reviewer</button>
        <button class="tab-btn" onclick="switchTab('manage')" id="tabManage"><i class="fas fa-layer-group"></i> Manage Content</button>
    </div>

    <!-- CREATE QUIZ TAB -->
    <div id="tabImportPanel">
        <div class="page-box">
            <div class="section-title">Create Quiz</div>
            <div id="quizEditBanner" class="edit-banner hidden">
                <span><i class="fas fa-pencil-alt"></i> Editing existing quiz</span>
                <button onclick="cancelEditQuiz()">✕ Cancel Edit</button>
            </div>
            <input type="hidden" id="quizEditId" value="">

            <div class="import-quiz-section">
                <div class="import-quiz-header">
                    <i class="fas fa-file-alt"></i>
                    <span>Import Questions from File</span>
                    <button class="btn-toggle-import" id="btnToggleImport" onclick="toggleImportSection()">
                        <i class="fas fa-chevron-down" id="importChevron"></i>
                    </button>
                </div>
                <div id="importQuizBody" class="import-quiz-body">
                    <div class="import-format-hint">
                        <div class="hint-title"><i class="fas fa-info-circle"></i> Expected file format:</div>
                        <pre class="hint-pre">1. What is photosynthesis?
                            A. Process of breathing
                            B. Making food using sunlight
                            C. Process of growth
                            D. Process of decomposition
                            Answer: B
                            Explanation: Plants use sunlight to produce food. (optional)

                            2. Next question here...
                            A. Option 1
                            B. Option 2
                            C. Option 3
                            D. Option 4
                            Answer: C
                        </pre>
                    </div>

                    <div class="import-card" id="quizImportDrop"
                         onclick="document.getElementById('quizImportFile').click()"
                         ondragover="handleDragOver(event,'quizImportDrop')"
                         ondragleave="handleDragLeave('quizImportDrop')"
                         ondrop="handleQuizFileDrop(event)">
                        <input type="file" id="quizImportFile" accept=".txt" onchange="handleQuizFileSelect(event)">
                        <div class="import-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="import-label">Upload Quiz File</div>
                        <div class="import-hint">Drag &amp; drop or <span>click to browse</span><br>Accepts <strong>.txt</strong> only</div>
                        <div id="quizImportFileBadge"></div>
                    </div>

                    <div id="quizImportPreview" class="hidden" style="margin-top:12px">
                        <div class="import-parse-result">
                            <span id="quizImportCount" class="parse-count"></span>
                            <button class="btn-sm edit" id="btnLoadImported" onclick="loadImportedQuestions()">
                                <i class="fas fa-check"></i> Load Questions into Builder
                            </button>
                            <button class="btn-sm delete" onclick="clearQuizImport()">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                        <div class="parsed-questions-wrap" id="parsedQuestionsWrap"></div>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="title-field-wrap">
                <div class="title-field-label"><i class="fas fa-tag"></i> Quiz Title <span style="color:#dc3545">*</span></div>
                <input type="text" class="title-input" id="quizTitle" placeholder="e.g. Crop Science Quiz 1…">
            </div>
            <div class="form-section">
                <label class="form-label">Learning Field <span style="color:#dc3545">*</span></label>
                <select class="form-control" id="quizField">
                    <option value="">— Select Field —</option>
                    <option>Agricultural Economics and Marketing</option>
                    <option>Agricultural Extension and Communication</option>
                    <option>Animal Science</option>
                    <option>Crop Science</option>
                    <option>Crop Protection</option>
                    <option>Soil Science</option>
                </select>
            </div>

            <div class="divider"></div>
            <label class="form-label">Questions</label>
            <div id="qBuilder"></div>
            <button class="btn-outline" style="margin-top:8px" onclick="addQuestion()"><i class="fas fa-plus"></i> Add Question</button>
            <div id="quizSaveStatus" class="upload-status hidden"><div class="spinner"></div><span id="quizSaveMsg">Saving…</span></div>
            <div class="action-row">
                <button class="btn-success" id="btnSaveQuiz" onclick="saveQuiz()"><i class="fas fa-save"></i> Save Quiz</button>
                <button class="btn-outline" onclick="clearQuiz()"><i class="fas fa-times"></i> Clear</button>
            </div>
        </div>
    </div>

    <!-- CREATE REVIEWER TAB -->
    <div id="tabReviewerPanel" class="hidden">
        <div class="page-box">
            <div class="section-title">Create Reviewer</div>
            <div id="reviewerEditBanner" class="edit-banner hidden">
                <span><i class="fas fa-pencil-alt"></i> Editing existing reviewer</span>
                <button onclick="cancelEditReviewer()">✕ Cancel Edit</button>
            </div>
            <input type="hidden" id="reviewerEditId" value="">

            <div class="title-field-wrap">
                <div class="title-field-label"><i class="fas fa-tag"></i> Reviewer Title <span style="color:#dc3545">*</span></div>
                <input type="text" class="title-input" id="reviewerTitle" placeholder="e.g. Introduction to Crop Science…">
            </div>
            <div class="form-section">
                <label class="form-label">Learning Field <span style="color:#dc3545">*</span></label>
                <select class="form-control" id="reviewerField">
                    <option value="">— Select Field —</option>
                    <option>Agricultural Economics and Marketing</option>
                    <option>Agricultural Extension and Communication</option>
                    <option>Animal Science</option>
                    <option>Crop Science</option>
                    <option>Crop Protection</option>
                    <option>Soil Science</option>
                </select>
            </div>

            <div class="import-card" id="reviewerDrop"
                 onclick="document.getElementById('reviewerFile').click()"
                 ondragover="handleDragOver(event,'reviewerDrop')"
                 ondragleave="handleDragLeave('reviewerDrop')"
                 ondrop="handleDrop(event,'reviewer')">
                <input type="file" id="reviewerFile" accept=".pdf,.txt" onchange="handleFileSelect(event,'reviewer')">
                <div class="import-icon"><i class="fas fa-file-pdf"></i></div>
                <div class="import-label">Upload PDF or Text File</div>
                <div class="import-hint">Drag &amp; drop or <span>click to browse</span><br>Accepts <strong>.txt</strong> only</div>
                <div id="reviewerFileBadge"></div>
                <div id="reviewerExtracting" class="hidden pdf-extracting"><div class="spinner"></div> Extracting text from PDF…</div>
            </div>
            <div id="reviewerExtractedWrap" style="margin-top:13px" class="hidden">
                <div id="reviewerSourceTag"></div>
                <div class="form-label" style="margin-top:5px">Extracted / Reviewer Text</div>
                <div class="text-display" id="reviewerPreviewDisplay"></div>
            </div>
            <div class="divider"></div>
            <div class="form-section">
                <label class="form-label">Or type / paste reviewer text directly</label>
                <textarea class="form-control" id="reviewerText" placeholder="Type or paste your reviewer content here…" oninput="onReviewerTextInput()"></textarea>
            </div>
            <div id="reviewerSaveStatus" class="upload-status hidden"><div class="spinner"></div><span id="reviewerSaveMsg">Saving…</span></div>
            <div class="action-row">
                <button class="btn-success" id="btnSaveReviewer" onclick="saveReviewer()"><i class="fas fa-save"></i> Save Reviewer</button>
                <button class="btn-outline" onclick="clearReviewer()"><i class="fas fa-times"></i> Clear</button>
            </div>
        </div>
    </div>

    <!-- MANAGE TAB -->
    <div id="tabManagePanel" class="hidden">
        <div class="page-box">
            <div class="section-title">Saved Reviewers</div>
            <div class="content-list" id="reviewerList"><div class="loading-row"><div class="spinner"></div> Loading…</div></div>
        </div>
        <div class="page-box">
            <div class="section-title">Saved Quizzes</div>
            <div class="content-list" id="quizList"><div class="loading-row"><div class="spinner"></div> Loading…</div></div>
        </div>
    </div>
</div>

<div class="toast" id="toast"><i class="fas fa-check-circle" id="toastIcon"></i><span id="toastMsg"></span></div>

<script>
const API = 'api/save_content.php';
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
const toggle  = document.getElementById('sidebarToggle');
function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('active'); }
function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); }
function toggleSidebar(){ sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); }
toggle.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', closeSidebar);
sidebar.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', () => { if (window.innerWidth < 768) closeSidebar(); });
});

let pendingQ = [], reviewerRawText = '', pendingFile = null;
let parsedImportedQ = [];
let importSectionOpen = true;

// ── IMPORT SECTION ───────────────────────────────────────────────────────────

function toggleImportSection() {
    importSectionOpen = !importSectionOpen;
    document.getElementById('importQuizBody').classList.toggle('collapsed', !importSectionOpen);
    document.getElementById('importChevron').className = importSectionOpen ? 'fas fa-chevron-down' : 'fas fa-chevron-right';
}

// ── API HELPERS ──────────────────────────────────────────────────────────────
async function phpGet(action,params={}){const qs=new URLSearchParams({action,...params}).toString();const res=await fetch(`${API}?${qs}`);const data=await res.json().catch(()=>({success:false,message:`HTTP ${res.status}`}));if(!res.ok||!data.success)throw new Error(data.message||`HTTP ${res.status}`);return data;}
async function phpPost(action,body={}){const res=await fetch(`${API}?action=${action}`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});const data=await res.json().catch(()=>({success:false,message:`HTTP ${res.status}`}));if(!res.ok||!data.success)throw new Error(data.message||`HTTP ${res.status}`);return data;}
async function phpDelete(action,id){const res=await fetch(`${API}?action=${action}&id=${id}`,{method:'DELETE'});const data=await res.json().catch(()=>({success:false,message:`HTTP ${res.status}`}));if(!res.ok)throw new Error(data.message||`HTTP ${res.status}`);return data;}

function switchTab(tab){['import','reviewer','manage'].forEach(t=>{const k=t[0].toUpperCase()+t.slice(1);document.getElementById('tab'+k).classList.toggle('active',t===tab);document.getElementById('tab'+k+'Panel').classList.toggle('hidden',t!==tab);});if(tab==='manage')renderManage();}
function handleDragOver(e,id){e.preventDefault();document.getElementById(id).classList.add('drag-over');}
function handleDragLeave(id){document.getElementById(id).classList.remove('drag-over');}

// ── FILE HANDLERS ────────────────────────────────────────────────────────────
function handleDrop(e,type){e.preventDefault();const f=e.dataTransfer.files[0];if(f)processFile(f,type);document.getElementById(type==='reviewer'?'reviewerDrop':'quizDrop').classList.remove('drag-over');}
function handleFileSelect(e,type){const f=e.target.files[0];if(f)processFile(f,type);}
function processFile(file,type){showFileBadge(type==='reviewer'?'reviewerFileBadge':'quizFileBadge',file.name,type);if(file.name.toLowerCase().endsWith('.pdf'))extractPdfText(file,type);else{const r=new FileReader();r.onload=e=>{if(type==='reviewer'){pendingFile=file;showReviewerText(e.target.result,'manual');}};r.readAsText(file);}}
function showFileBadge(bid,name,type){document.getElementById(bid).innerHTML=`<div class="file-badge"><i class="fas fa-file-check"></i>${name}<button class="remove-file" onclick="clearFileInput('${type}')"><i class="fas fa-times"></i></button></div>`;}
function clearFileInput(type){if(type==='reviewer'){document.getElementById('reviewerFileBadge').innerHTML='';document.getElementById('reviewerFile').value='';document.getElementById('reviewerExtracting').classList.add('hidden');document.getElementById('reviewerExtractedWrap').classList.add('hidden');document.getElementById('reviewerText').value='';reviewerRawText='';pendingFile=null;}}

async function extractPdfText(file, type) {
    const eid = type === 'quizImport' ? 'quizImportExtracting' : 'reviewerExtracting';
    document.getElementById(eid).classList.remove('hidden');
    try {
        const pdf = await pdfjsLib.getDocument({data: await file.arrayBuffer()}).promise;
        let text = '';
        for (let i = 1; i <= pdf.numPages; i++) {
            const pg = await pdf.getPage(i);
            const c  = await pg.getTextContent();
            text += c.items.map(x => x.str).join(' ') + '\n\n';
        }
        text = text.trim();
        document.getElementById(eid).classList.add('hidden');
        if (!text) { showToast('PDF appears image-based — no text extracted.', 'error'); return; }
        if (type === 'quizImport') {
            processImportedText(text, pdf.numPages);
        } else {
            pendingFile = file;
            showReviewerText(text, 'pdf');
            showToast(`Extracted text from PDF (${pdf.numPages} page${pdf.numPages > 1 ? 's' : ''})`);
        }
    } catch {
        document.getElementById(eid).classList.add('hidden');
        showToast('Failed to read PDF.', 'error');
    }
}

function handleQuizFileDrop(e) {
    e.preventDefault();
    document.getElementById('quizImportDrop').classList.remove('drag-over');
    const f = e.dataTransfer.files[0];
    if (f) handleQuizFile(f);
}
function handleQuizFileSelect(e) {
    const f = e.target.files[0];
    if (f) handleQuizFile(f);
}
function handleQuizFile(file) {
    if (!file.name.toLowerCase().endsWith('.txt')) {
        showToast('Only .txt files are accepted for quiz import.', 'error');
        return;
    }
    document.getElementById('quizImportFileBadge').innerHTML =
        `<div class="file-badge"><i class="fas fa-file-check"></i>${esc(file.name)}<button class="remove-file" onclick="clearQuizImport()"><i class="fas fa-times"></i></button></div>`;
    const r = new FileReader();
    r.onload = e => processImportedText(e.target.result, null);
    r.readAsText(file);
}

function processImportedText(text, pages) {
    parsedImportedQ = parseQuizText(text);
    if (!parsedImportedQ.length) {
        showToast('No questions found. Please check the file format.', 'error');
        return;
    }
    const suffix = pages ? ` (${pages} page${pages > 1 ? 's' : ''})` : '';
    showToast(`Found ${parsedImportedQ.length} question${parsedImportedQ.length > 1 ? 's' : ''}${suffix}`);
    renderParsedPreview();
}

function parseQuizText(raw) {
    const questions = [];
    const lines = raw.split(/\r?\n/).map(l => l.trim()).filter(l => l !== '');
    let current = null;
    const flushCurrent = () => {
        if (current && current.q && current.options.length >= 2) {
            while (current.options.length < 4) current.options.push('');
            questions.push(current);
        }
        current = null;
    };
    const reQuestion = /^(\d+)[.)]\s+(.+)$/;
    const reOption   = /^([A-Da-d])[.)]\s+(.+)$/;
    const reAnswer   = /^(?:correct\s+)?answer\s*[:\-]\s*([A-Da-d])[.).]?\s*.*/i;
    const reExplain  = /^explanation\s*[:\-]\s*(.+)/i;
    for (const line of lines) {
        const qMatch = reQuestion.exec(line);
        if (qMatch) { flushCurrent(); current = { q: qMatch[2].trim(), options: [], correctIndex: 0, explanation: '' }; continue; }
        if (!current) continue;
        const optMatch = reOption.exec(line);
        if (optMatch) { current.options.push(optMatch[2].trim()); continue; }
        const ansMatch = reAnswer.exec(line);
        if (ansMatch) { const letter = ansMatch[1].toUpperCase(); current.correctIndex = ['A','B','C','D'].indexOf(letter); if (current.correctIndex < 0) current.correctIndex = 0; continue; }
        const explMatch = reExplain.exec(line);
        if (explMatch) { current.explanation = explMatch[1].trim(); continue; }
        if (current && !current.options.length) current.q += ' ' + line;
    }
    flushCurrent();
    return questions;
}

function renderParsedPreview() {
    const wrap = document.getElementById('parsedQuestionsWrap');
    const letters = ['A','B','C','D'];
    wrap.innerHTML = parsedImportedQ.map((q, i) => `
        <div class="parsed-q-card">
            <div class="parsed-q-num">Question ${i + 1}</div>
            <div class="parsed-q-text">${esc(q.q)}</div>
            <div class="parsed-options">
                ${q.options.map((opt, oi) => opt ? `
                    <div class="parsed-opt ${oi === q.correctIndex ? 'correct' : ''}">
                        <span class="opt-letter">${letters[oi]}.</span>
                        <span>${esc(opt)}</span>
                        ${oi === q.correctIndex ? '<i class="fas fa-check" style="margin-left:auto;font-size:10px"></i>' : ''}
                    </div>` : '').join('')}
            </div>
            ${q.explanation ? `<div class="parsed-explanation"><i class="fas fa-lightbulb"></i> ${esc(q.explanation)}</div>` : ''}
        </div>
    `).join('');
    document.getElementById('quizImportCount').textContent = `${parsedImportedQ.length} question${parsedImportedQ.length !== 1 ? 's' : ''} detected`;
    document.getElementById('quizImportPreview').classList.remove('hidden');
}

function loadImportedQuestions() {
    if (!parsedImportedQ.length) return;
    const mapped = parsedImportedQ.map(q => ({ q: q.q, a: q.options, c: q.correctIndex, explanation: q.explanation || '' }));
    const builderEmpty = pendingQ.length === 0 || (pendingQ.length === 1 && !pendingQ[0].q);
    if (builderEmpty) pendingQ = mapped;
    else pendingQ = [...pendingQ, ...mapped];
    renderQBuilder();
    if (importSectionOpen) toggleImportSection();
    showToast(`${mapped.length} question${mapped.length !== 1 ? 's' : ''} loaded into builder!`);
    document.getElementById('qBuilder').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function clearQuizImport() {
    parsedImportedQ = [];
    document.getElementById('quizImportFileBadge').innerHTML = '';
    document.getElementById('quizImportFile').value = '';
    document.getElementById('quizImportPreview').classList.add('hidden');
    document.getElementById('parsedQuestionsWrap').innerHTML = '';
}

// ── REVIEWER HELPERS ─────────────────────────────────────────────────────────
function showReviewerText(text,source){reviewerRawText=text;document.getElementById('reviewerExtractedWrap').classList.remove('hidden');document.getElementById('reviewerSourceTag').innerHTML=source==='pdf'?`<span class="source-tag pdf"><i class="fas fa-file-pdf"></i> Extracted from PDF</span>`:`<span class="source-tag manual"><i class="fas fa-keyboard"></i> Manually entered</span>`;document.getElementById('reviewerPreviewDisplay').textContent=text;document.getElementById('reviewerText').value=text;}
function onReviewerTextInput(){const val=document.getElementById('reviewerText').value;if(val.trim()){reviewerRawText=val;document.getElementById('reviewerExtractedWrap').classList.remove('hidden');document.getElementById('reviewerSourceTag').innerHTML=`<span class="source-tag manual"><i class="fas fa-keyboard"></i> Manually entered</span>`;document.getElementById('reviewerPreviewDisplay').textContent=val;}else{document.getElementById('reviewerExtractedWrap').classList.add('hidden');reviewerRawText='';}}

// ── QUIZ BUILDER ─────────────────────────────────────────────────────────────
function addQuestion(){pendingQ.push({q:'',a:['','','',''],c:0,explanation:''});renderQBuilder();}
function removeQuestion(i){pendingQ.splice(i,1);renderQBuilder();}
function setCorrect(qi,oi){pendingQ[qi].c=oi;renderQBuilder();}
function renderQBuilder(){document.getElementById('qBuilder').innerHTML=pendingQ.map((q,qi)=>`<div class="q-card"><div class="q-card-header"><span class="q-num">Question ${qi+1}</span><button class="btn-icon" onclick="removeQuestion(${qi})"><i class="fas fa-trash"></i></button></div><input class="form-control" placeholder="Enter question text…" value="${esc(q.q)}" oninput="pendingQ[${qi}].q=this.value" style="margin-bottom:10px"><div class="options-row">${q.a.map((a,oi)=>`<div class="option-input-wrap ${q.c===oi?'correct-opt':''}"><input type="radio" name="corr-${qi}" ${q.c===oi?'checked':''} onchange="setCorrect(${qi},${oi})"><input type="text" placeholder="Option ${oi+1}" value="${esc(a)}" oninput="pendingQ[${qi}].a[${oi}]=this.value"></div>`).join('')}</div><div class="explanation-wrap"><div class="explanation-label"><i class="fas fa-lightbulb"></i> Explanation <span style="font-weight:400;color:#9ca3af;font-size:10px;text-transform:none">(why the answer is correct)</span></div><textarea class="explanation-input" placeholder="Explain why the correct answer is right…" oninput="pendingQ[${qi}].explanation=this.value">${esc(q.explanation||'')}</textarea></div></div>`).join('');}
function esc(s){return(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}

// ── SAVE QUIZ ────────────────────────────────────────────────────────────────
async function saveQuiz(){
    const title=document.getElementById('quizTitle').value.trim();
    const field=document.getElementById('quizField').value;
    const editId=document.getElementById('quizEditId').value;

    if(!title){showToast('Please enter a quiz title.','error');return;}
    if(!field){showToast('Please select a learning field.','error');return;}
    if(!pendingQ.length){showToast('Add at least one question.','error');return;}

    document.querySelectorAll('#qBuilder .q-card').forEach((card,qi)=>{
        if(!pendingQ[qi])return;
        const qInput=card.querySelector('input.form-control');
        if(qInput)pendingQ[qi].q=qInput.value.trim();
        card.querySelectorAll('.option-input-wrap input[type="text"]').forEach((inp,oi)=>{
            if(pendingQ[qi].a)pendingQ[qi].a[oi]=inp.value.trim();
        });
        const expl=card.querySelector('textarea');
        if(expl)pendingQ[qi].explanation=expl.value.trim();
    });

    const questions=pendingQ.filter(q=>q.q&&q.a&&q.a.filter(Boolean).length>=2).map(q=>({q:q.q,a:q.a,c:q.c,explanation:q.explanation||''}));
    if(!questions.length){showToast('Each question needs text and at least 2 options.','error');return;}

    setFormBusy('btnSaveQuiz','quizSaveStatus','quizSaveMsg',true,'Saving…');
    try{
        const payload={title,field,questions};
        if(editId)payload.id=parseInt(editId);
        const result=await phpPost('save_quiz',payload);
        showToast(result.message||'Quiz saved!');
        clearQuiz();
        renderManage();
    }catch(e){
        showToast('Error: '+e.message,'error');
    }finally{
        setFormBusy('btnSaveQuiz','quizSaveStatus','quizSaveMsg',false,'','Save Quiz');
    }
}

function clearQuiz(){
    document.getElementById('quizEditId').value='';
    document.getElementById('quizTitle').value='';
    document.getElementById('quizField').value='';
    document.getElementById('quizEditBanner').classList.add('hidden');
    pendingQ=[];
    renderQBuilder();
    addQuestion();
    clearQuizImport();
}

function cancelEditQuiz(){clearQuiz();}

// ── SAVE REVIEWER ────────────────────────────────────────────────────────────
async function saveReviewer() {
    const title   = document.getElementById('reviewerTitle').value.trim();
    const field   = document.getElementById('reviewerField').value;
    const content = (reviewerRawText || document.getElementById('reviewerText').value).trim();
    const editId  = document.getElementById('reviewerEditId').value;

    if (!title)   { showToast('Please enter a reviewer title.', 'error'); return; }
    if (!field)   { showToast('Please select a learning field.', 'error'); return; }
    if (!content) { showToast('Reviewer content is empty.', 'error'); return; }

    setFormBusy('btnSaveReviewer', 'reviewerSaveStatus', 'reviewerSaveMsg', true, 'Saving…');
    try {
        const payload = { title, field, content };
        if (editId) payload.id = editId;
        const result = await phpPost('save_reviewer', payload);
        showToast(`Reviewer "${title}" saved!`);
        clearReviewer();
        renderManage();
    } catch (e) {
        showToast('Error: ' + e.message, 'error');
    } finally {
        setFormBusy('btnSaveReviewer', 'reviewerSaveStatus', 'reviewerSaveMsg', false, '', 'Save Reviewer');
    }
}

function clearReviewer() {
    document.getElementById('reviewerEditId').value = '';
    document.getElementById('reviewerTitle').value  = '';
    document.getElementById('reviewerField').value  = '';
    document.getElementById('reviewerText').value   = '';
    document.getElementById('reviewerFileBadge').innerHTML = '';
    document.getElementById('reviewerFile').value   = '';
    document.getElementById('reviewerExtracting').classList.add('hidden');
    document.getElementById('reviewerExtractedWrap').classList.add('hidden');
    document.getElementById('reviewerEditBanner').classList.add('hidden');
    reviewerRawText = '';
    pendingFile     = null;
}

function cancelEditReviewer(){ clearReviewer(); }

// ── MANAGE TAB ───────────────────────────────────────────────────────────────
async function renderManage() {
    const rl = document.getElementById('reviewerList');
    rl.innerHTML = '<div class="loading-row"><div class="spinner"></div> Loading reviewers…</div>';
    try {
        const res = await phpGet('reviewers');
        rl.innerHTML = res.data.length
            ? res.data.map(r => {
                return `<div class="content-item">
                    <div class="ci-icon reviewer"><i class="fas fa-file-alt"></i></div>
                    <div class="ci-info">
                        <div class="ci-name">${esc(r.field)}</div>
                        <div class="ci-title-row">${esc(r.title)}</div>
                        <div class="ci-meta">${esc((r.content||'').substring(0,80))}…</div>
                    </div>
                    <div class="ci-actions">
                        <button class="btn-sm edit" onclick="editReviewer(${r.id})"><i class="fas fa-edit"></i> Edit</button>
                        <button class="btn-sm delete" onclick="deleteReviewer(${r.id},'${esc(r.title)}')"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
            }).join('')
            : '<div class="empty-state"><i class="fas fa-file-alt"></i>No reviewers yet.</div>';
    } catch {
        rl.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i>Failed to load.</div>';
    }

    const ql = document.getElementById('quizList');
    ql.innerHTML = '<div class="loading-row"><div class="spinner"></div> Loading quizzes…</div>';
    try {
        const res = await phpGet('quizzes');
        ql.innerHTML = res.data.length
            ? res.data.map(q => {
                return `<div class="content-item">
                    <div class="ci-icon quiz"><i class="fas fa-question-circle"></i></div>
                    <div class="ci-info">
                        <div class="ci-name">${esc(q.field)}</div>
                        <div class="ci-title-row">${esc(q.title)}</div>
                        <div class="ci-meta">${q.question_count} question${q.question_count!=1?'s':''}</div>
                    </div>
                    <div class="ci-actions">
                        <button class="btn-sm edit" onclick="editQuiz(${q.id})"><i class="fas fa-edit"></i> Edit</button>
                        <button class="btn-sm delete" onclick="deleteQuiz(${q.id},'${esc(q.title)}')"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
            }).join('')
            : '<div class="empty-state"><i class="fas fa-question-circle"></i>No quizzes yet.</div>';
    } catch {
        ql.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i>Failed to load.</div>';
    }
}

async function editReviewer(id) {
    switchTab('reviewer');
    showToast('Loading reviewer…');
    try {
        const res = await phpGet('reviewer_detail', {id});
        const r   = res.data;
        document.getElementById('reviewerEditId').value    = r.id;
        document.getElementById('reviewerTitle').value     = r.title;
        document.getElementById('reviewerField').value     = r.field;
        showReviewerText(r.content, 'manual');
        document.getElementById('reviewerEditBanner').classList.remove('hidden');
        window.scrollTo({top:0, behavior:'smooth'});
        showToast('Reviewer loaded — make edits and save.');
    } catch(e) {
        showToast('Could not load reviewer: ' + e.message, 'error');
    }
}

async function deleteReviewer(id,title){if(!confirm(`Delete reviewer "${title}"?`))return;try{await phpDelete('delete_reviewer',id);showToast('Reviewer deleted.');renderManage();}catch(e){showToast('Delete failed: '+e.message,'error');}}

async function editQuiz(id){
    switchTab('import');
    showToast('Loading quiz…');
    try{
        const res=await phpGet('quiz_detail',{id});
        const q=res.data;
        document.getElementById('quizEditId').value=q.id;
        document.getElementById('quizTitle').value=q.title;
        document.getElementById('quizField').value=q.field;
        pendingQ=q.questions.map(row=>{
            let opts=row.options_json;
            if(typeof opts==='string'){try{opts=JSON.parse(opts);}catch{opts=[];}}
            if(!Array.isArray(opts))opts=Object.values(opts);
            return{q:row.question_text||'',a:opts,c:Number(row.correct_index)||0,explanation:row.explanation||''};
        });
        renderQBuilder();
        document.getElementById('quizEditBanner').classList.remove('hidden');
        window.scrollTo({top:0,behavior:'smooth'});
        showToast('Quiz loaded — make edits and save.');
    }catch(e){
        showToast('Could not load quiz: '+e.message,'error');
    }
}

async function deleteQuiz(id,title){if(!confirm(`Delete quiz "${title}"?`))return;try{await phpDelete('delete_quiz',id);showToast('Quiz deleted.');renderManage();}catch(e){showToast('Delete failed: '+e.message,'error');}}

// ── UTILITIES ────────────────────────────────────────────────────────────────
function setFormBusy(btnId,statusId,msgId,busy,msg='',label=''){const btn=document.getElementById(btnId);btn.disabled=busy;document.getElementById(statusId).classList.toggle('hidden',!busy);if(busy){btn.innerHTML=`<div class="spinner" style="width:14px;height:14px;border-width:2px;border-color:rgba(255,255,255,.3);border-top-color:#fff"></div> Saving…`;document.getElementById(msgId).textContent=msg;}else{btn.innerHTML=`<i class="fas fa-save"></i> ${label}`;}}
function showToast(msg,type='success'){const t=document.getElementById('toast');t.style.background=type==='error'?'#dc3545':'var(--green-dark)';document.getElementById('toastIcon').className=type==='error'?'fas fa-exclamation-circle':'fas fa-check-circle';document.getElementById('toastMsg').innerText=msg;t.classList.add('show');clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove('show'),3200);}

addQuestion();
</script>
</body>
</html>