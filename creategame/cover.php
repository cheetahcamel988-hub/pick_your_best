<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Worldcup - Pick Your Best</title>
    <link rel="stylesheet" href="cover.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="glass-bg"></div>

    <div class="main-wrapper">
        <header class="create-header">
            <div class="logo-area" onclick="window.location.href='../index.php'">
                <span class="logo-dot"></span> Pick Your Best
            </div>
        </header>

        <div class="container">
            <div class="step-indicator">
                <div class="step-pill active" id="s1-label">
                    <i class="fas fa-paint-roller"></i> <span>Cover</span>
                </div>
                <div class="step-line"></div>
                <div class="step-pill" id="s2-label">
                    <i class="fas fa-list-ul"></i> <span>Choices</span>
                </div>
                <div class="step-line"></div>
                <div class="step-pill" id="s3-label">
                    <i class="fas fa-check-circle"></i> <span>Publish</span>
                </div>
            </div>

            <div class="glass-card">
                <div id="step-1-content" class="step-content">
                    <div class="input-section">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" id="gameTitle" placeholder="Give your worldcup a name...">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="gameDesc" rows="3" placeholder="Tell people what this is about..."></textarea>
                        </div>
                    </div>

                    <div class="upload-wrapper">
                        <label>Main Cover</label>
                        <div class="upload-box" onclick="document.getElementById('mainCoverInput').click()">
                            <input type="file" id="mainCoverInput" hidden accept="image/*" onchange="previewMainCover(this)">
                            <div id="mainCoverStatus">
                                <div class="icon-circle"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p>Click to browse cover</p>
                            </div>
                            <img id="mainCoverPreview" style="display:none; width:100%; border-radius:12px;">
                        </div>
                    </div>

                    <div class="footer-actions">
                        <button class="btn btn-primary" onclick="nav(2)">Next Step <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
                <div id="step-2-content" class="step-content" style="display:none;">
                    <div class="type-selector">
                        <div class="type-box active" id="type-image" onclick="setType('image')">
                            <i class="fas fa-image"></i> <span>Image</span>
                        </div>
                        <div class="type-box" id="type-video" onclick="setType('video')">
                            <i class="fas fa-video"></i> <span>Video</span>
                        </div>
                    </div>

                    <div id="upload-image-area">
                        <div class="upload-zone" onclick="document.getElementById('choiceFiles').click()">
                            <input type="file" id="choiceFiles" hidden multiple accept="image/*" onchange="handleChoices(this)">
                            <div class="icon-circle"><i class="fas fa-cloud-upload-alt"></i></div>
                            <h3>Click to upload choices</h3>
                            <p>Select multiple images for your battle</p>
                        </div>
                    </div>

                    <div id="upload-video-area" style="display: none;">
                        <div class="video-input-wrapper">
                            <div class="video-input-group">
                                <input type="text" id="youtubeUrl" placeholder="Paste YouTube URL here...">
                                <button class="btn btn-add-video" onclick="addYoutubeVideo()">+ Add</button>
                            </div>
                            <p class="input-hint">Enter a YouTube link to add it to your choices</p>
                        </div>
                    </div>

                    <div id="choiceGrid"></div>

                    <div class="footer-actions split">
                        <button class="btn btn-outline" onclick="nav(1)"><i class="fas fa-chevron-left"></i> Back</button>
                        <button class="btn btn-primary" onclick="nav(3)">Continue <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <div id="step-3-content" class="step-content" style="display:none;">
                    <div class="publish-grid">
                        <div class="form-group">
                            <label>Visibility</label>
                            <select id="gameVis">
                                <option value="public">🌍 Public (Recommended)</option>
                                <option value="private">🔒 Private</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select id="gameCat">
                                <option value="animation">🎬 Animation</option>
                                <option value="movie">🎥 Movie</option>
                                <option value="food">🍕 Food</option>
                                <option value="game">🎮 Game</option>
                                <option value="music">🎶 music</option>
                                <option value="other">✨ Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="footer-actions split">
                        <button class="btn btn-outline" onclick="nav(2)"><i class="fas fa-chevron-left"></i> Back</button>
                        <button class="btn btn-success" onclick="finish()">Ready to Launch! 🚀</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="successModal" class="modal-overlay" style="display:none;">
        <div class="modal-card">
            <div class="modal-icon">
                <i class="fas fa-rocket"></i>
            </div>
            <h2>สร้างเกมสำเร็จแล้ว!</h2>
            <p>เกมของคุณพร้อมให้เล่นแล้ว</p>
            <div class="modal-actions">
                <button class="btn btn-primary" onclick="window.location.href='../index.php'">
                    Go to Home <i class="fas fa-home"></i>
                </button>
            </div>
        </div>
    </div>
    <div id="alertModal" class="modal-overlay" style="display:none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); align-items: center; justify-content: center;">
        <div class="modal-card" style="background: #1a1a1a; padding: 30px; border-radius: 24px; text-align: center; border: 1px solid #333; max-width: 400px; width: 90%;">
            <div class="modal-icon" style="background: rgba(255, 75, 43, 0.1); color: #ff4b2b; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 40px;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 style="color: white; margin-bottom: 10px;">Oops!</h2>
            <p id="alertMessage" style="color: #aaa; margin-bottom: 25px; line-height: 1.5;"></p>
            <div class="modal-actions">
                <button class="btn btn-primary" onclick="closeAlert()" style="width: 100%; background: #ff4b2b; border: none; padding: 12px; border-radius: 12px; color: white; font-weight: bold; cursor: pointer;">
                    I Understand
                </button>
            </div>
        </div>
    </div>
    <style>
        .modal-overlay {
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 9999;
        }

        .modal-card {
            background: #161616;
            border: 1px solid #333;
            padding: 40px;
            border-radius: 28px;
            text-align: center;
            animation: modalPop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes modalPop {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
    <script src="script.js"></script>
</body>

</html>