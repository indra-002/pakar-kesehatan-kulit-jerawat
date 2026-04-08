@extends('layouts.app')

@section('title', 'Konsultasi - Sistem Pakar Kesehatan')

@section('styles')
<style>
    .konsultasi-section {
        padding: 40px 0 80px;
        min-height: 80vh;
        background: linear-gradient(180deg, #f0fdfa 0%, #fff 50%);
    }

    .konsultasi-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .konsultasi-header {
        background: var(--gradient-primary);
        padding: 1.5rem 2rem;
        color: #fff;
    }

    .konsultasi-header h3 {
        font-weight: 700;
        margin: 0;
    }

    .konsultasi-body {
        padding: 2rem;
    }

    .question-box {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s;
    }

    .question-box.active {
        border-color: var(--primary);
        background: #f0fdfa;
    }

    .question-label {
        font-weight: 600;
        font-size: 1.05rem;
        color: var(--dark);
        margin-bottom: 1rem;
    }

    .btn-ya {
        background: var(--primary);
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-ya:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        color: #fff;
    }

    .btn-tidak {
        background: #ef4444;
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-tidak:hover {
        background: #dc2626;
        transform: translateY(-2px);
        color: #fff;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .progress {
        height: 8px;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .progress-bar {
        background: var(--gradient-primary);
        border-radius: 10px;
        transition: width 0.4s ease;
    }

    #loadingSpinner {
        display: inline-block;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(53, 117, 137, 0.15);
    }
</style>
@endsection

@section('content')
<section class="konsultasi-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="konsultasi-card fade-in">
                    <div class="konsultasi-header">
                        <h3><i class="fas fa-stethoscope me-2"></i> Konsultasi Diagnosis</h3>
                        <small class="opacity-75">Jawab pertanyaan untuk diagnosis jenis jerawat pada kulit wajah</small>
                    </div>
                    <div class="konsultasi-body">
                        <form action="{{ route('konsultasi.proses') }}" method="POST" id="konsultasiForm">
                            @csrf
                            <!-- Nama Pengguna -->
                            <div id="namaSection">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-user me-1"></i> Nama Pengguna
                                    </label>
                                    <input type="text" class="form-control" id="nmpengguna" name="nmpengguna"
                                        maxlength="50" required placeholder="Masukkan nama Anda">
                                </div>
                                <button type="button" class="btn btn-ya" id="startBtn" onclick="startKonsultasi()">
                                    <i class="fas fa-play me-1"></i> Mulai Konsultasi
                                </button>
                            </div>

                            <!-- Questions Section (hidden initially) -->
                            <div id="questionSection" style="display: none;">
                                <div class="progress-info">
                                    <span class="badge bg-primary" id="progressLabel">Pertanyaan 1</span>
                                    <span class="text-muted small" id="progressCount"></span>
                                </div>
                                <div class="progress mb-3">
                                    <div class="progress-bar" id="progressBar" style="width: 0%"></div>
                                </div>
                                <div id="questions-container"></div>
                            </div>

                            <!-- Loading -->
                            <div id="loadingSection" style="display: none;" class="text-center py-4">
                                <div class="spinner-border text-primary" id="loadingSpinner"></div>
                                <p class="mt-2 text-muted">Memuat pertanyaan...</p>
                            </div>

                            <!-- Process Button -->
                            <div id="processSection" style="display: none;" class="text-center py-3">
                                <p class="text-success fw-semibold mb-3">
                                    <i class="fas fa-check-circle me-1"></i> Semua pertanyaan telah dijawab!
                                </p>
                                <button class="btn btn-ya btn-lg" type="submit">
                                    <i class="fas fa-diagram-project me-1"></i> Proses Diagnosis
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    var currentQuestionIndex = 0;
    var allQuestions = [];
    var askedSymptoms = {};
    var skippedDiseases = {};
    var symptomDiseaseMap = {};
    var totalUniqueQuestions = 0;
    var answeredCount = 0;

    function startKonsultasi() {
        var nama = document.getElementById('nmpengguna').value.trim();
        if (!nama) {
            alert('Silakan masukkan nama pengguna!');
            return;
        }

        document.getElementById('namaSection').style.display = 'none';
        document.getElementById('loadingSection').style.display = 'block';

        // Fetch questions
        fetch('{{ route("api.questions") }}')
            .then(response => response.json())
            .then(data => {
                allQuestions = data;
                // Build symptom-disease map
                data.forEach(q => {
                    if (!symptomDiseaseMap[q.idgejala]) {
                        symptomDiseaseMap[q.idgejala] = [];
                    }
                    symptomDiseaseMap[q.idgejala].push(q.idpenyakit);
                });

                // Count unique questions
                var uniqueSymptoms = {};
                data.forEach(q => { uniqueSymptoms[q.idgejala] = true; });
                totalUniqueQuestions = Object.keys(uniqueSymptoms).length;

                document.getElementById('loadingSection').style.display = 'none';
                document.getElementById('questionSection').style.display = 'block';
                displayQuestion();
            })
            .catch(() => {
                alert('Error memuat pertanyaan. Silakan coba lagi.');
                document.getElementById('loadingSection').style.display = 'none';
                document.getElementById('namaSection').style.display = 'block';
            });
    }

    function displayQuestion() {
        while (currentQuestionIndex < allQuestions.length) {
            var question = allQuestions[currentQuestionIndex];
            if (!askedSymptoms[question.idgejala] && !skippedDiseases[question.idpenyakit]) {
                answeredCount++;
                var progress = Math.round((answeredCount / totalUniqueQuestions) * 100);
                document.getElementById('progressBar').style.width = Math.min(progress, 100) + '%';
                document.getElementById('progressLabel').textContent = 'Pertanyaan ' + answeredCount;
                document.getElementById('progressCount').textContent = answeredCount + ' / ~' + totalUniqueQuestions;

                var html = `
                    <div class="question-box active">
                        <p class="question-label">
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            Apakah Anda mengalami <strong>${question.nmgejala}</strong>?
                        </p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-ya" onclick="nextQuestion('ya', ${currentQuestionIndex}, ${question.idgejala}, ${question.idpenyakit})">
                                <i class="fas fa-check me-1"></i> Ya
                            </button>
                            <button type="button" class="btn btn-tidak" onclick="nextQuestion('tidak', ${currentQuestionIndex}, ${question.idgejala}, ${question.idpenyakit})">
                                <i class="fas fa-times me-1"></i> Tidak
                            </button>
                        </div>
                    </div>`;
                document.getElementById('questions-container').innerHTML = html;
                return;
            }
            currentQuestionIndex++;
        }

        // All questions answered
        document.getElementById('questionSection').style.display = 'none';
        document.getElementById('processSection').style.display = 'block';
        document.getElementById('progressBar').style.width = '100%';
    }

    function nextQuestion(answer, index, idgejala, idpenyakit) {
        if (answer === 'tidak') {
            if (symptomDiseaseMap[idgejala]) {
                symptomDiseaseMap[idgejala].forEach(disease => {
                    skippedDiseases[disease] = true;
                });
            }
        }

        askedSymptoms[idgejala] = true;

        // Add hidden inputs
        var form = document.getElementById('konsultasiForm');

        var inputAnswer = document.createElement('input');
        inputAnswer.type = 'hidden';
        inputAnswer.name = 'jawaban' + index;
        inputAnswer.value = answer;
        form.appendChild(inputAnswer);

        var inputGejala = document.createElement('input');
        inputGejala.type = 'hidden';
        inputGejala.name = 'idgejala' + index;
        inputGejala.value = idgejala;
        form.appendChild(inputGejala);

        currentQuestionIndex++;
        displayQuestion();
    }
</script>
@endsection
