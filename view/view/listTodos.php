<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.65);
            --glass-border: rgba(255, 255, 255, 0.8);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --text-main: #1e293b;
            --text-light: #64748b;
            
            --gradient-bg: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        }

        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            /* Animated Background */
            background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #a18cd1, #fbc2eb);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            color: var(--text-main);
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* --- CONTAINER UTAMA (KACA) --- */
        .glass-container {
            width: 100%;
            max-width: 480px;
            margin-top: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi Lingkaran Cahaya */
        .glow-decor {
            position: absolute;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(99,102,241,0.4) 0%, rgba(0,0,0,0) 70%);
            top: -50px; left: -50px;
            z-index: 0;
            pointer-events: none;
        }

        /* --- HEADER & PROGRESS --- */
        .header-section {
            position: relative;
            z-index: 1;
            margin-bottom: 25px;
        }

        .greeting {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
            line-height: 1.2;
        }
        
        .sub-greeting {
            font-size: 14px;
            color: var(--text-light);
            margin-top: 5px;
        }

        /* Progress Bar */
        .progress-container {
            margin-top: 20px;
        }
        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-light);
        }
        .progress-track {
            width: 100%;
            height: 8px;
            background: rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        /* --- LIST TUGAS --- */
        ul { list-style: none; padding: 0; margin: 0; position: relative; z-index: 1; }

        .task-item {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255,255,255,0.6);
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 12px;
            display: flex;
            gap: 12px;
            transition: all 0.3s ease;
            cursor: default;
        }

        .task-item:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-3px) scale(1.01);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .task-main { flex: 1; }

        .category-pill {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }
        .cat-teori { background: #e0e7ff; color: #4338ca; }
        .cat-praktek { background: #fff7ed; color: #c2410c; }

        .task-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-main);
            display: block;
            margin-bottom: 4px;
        }
        .task-title.done { text-decoration: line-through; color: #94a3b8; }

        .task-desc { font-size: 13px; color: var(--text-light); line-height: 1.4; display: block; margin-bottom: 10px; }

        .deadline-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 8px;
            border-radius: 6px;
            width: fit-content;
        }
        .dl-danger { background: #fef2f2; color: #ef4444; }
        .dl-warn { background: #fffbeb; color: #f59e0b; }
        .dl-safe { background: #f0fdf4; color: #15803d; }
        .dl-neutral { background: rgba(0,0,0,0.05); color: var(--text-light); }

        /* Tombol Aksi (Floating Right) */
        .action-buttons {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
        }
        
        .icon-btn {
            width: 36px; height: 36px;
            border-radius: 12px;
            border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: 0.2s;
            color: white;
        }
        .btn-done { background: linear-gradient(135deg, #34d399, #10b981); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2); }
        .btn-edit { background: linear-gradient(135deg, #60a5fa, #3b82f6); box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2); }
        .btn-del { background: linear-gradient(135deg, #f87171, #ef4444); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
        
        .icon-btn:hover { transform: scale(1.1); }

        /* --- FORM TAMBAH BARU --- */
        .new-task-zone {
            margin-top: 30px;
            background: rgba(255,255,255,0.5);
            padding: 20px;
            border-radius: 20px;
            border: 1px dashed rgba(0,0,0,0.1);
        }

        .zone-title { font-size: 14px; font-weight: 700; margin-bottom: 15px; color: var(--text-main); display: flex; align-items: center; gap:8px; }

        .input-glass {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 12px;
            margin-bottom: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
            transition: 0.3s;
        }
        .input-glass:focus { outline: none; background: white; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.15); border-color: var(--primary); }

        .row-inputs { display: flex; gap: 10px; }
        
        button.submit-glass {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
            transition: 0.3s;
            font-family: 'Outfit', sans-serif;
        }
        button.submit-glass:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(79, 70, 229, 0.4); }

        /* --- MODAL --- */
        .modal-overlay {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center; align-items: center;
            animation: fadeIn 0.3s;
        }
        .modal-glass {
            background: white;
            padding: 30px;
            width: 90%; max-width: 400px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: popUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes fadeIn { from {opacity:0} to {opacity:1} }
        @keyframes popUp { from {transform: scale(0.8); opacity:0} to {transform: scale(1); opacity:1} }

    </style>
</head>
<body>

<div class="glass-container">
    <div class="glow-decor"></div>

    <?php 
        // --- PERBAIKAN ZONA WAKTU ---
        date_default_timezone_set('Asia/Jakarta'); // Mengatur waktu ke WIB
        
        $userName = "Shelly"; 
        
        // Logic Waktu
        $hour = date('H');
        if ($hour >= 3 && $hour < 11) $timeGreet = "Selamat Pagi";
        elseif ($hour >= 11 && $hour < 15) $timeGreet = "Selamat Siang";
        elseif ($hour >= 15 && $hour < 18) $timeGreet = "Selamat Sore";
        else $timeGreet = "Selamat Malam";

        // Logic Statistik
        $total = count($todos);
        $pending = 0;
        $completed = 0;
        foreach ($todos as $t) { 
            if (!$t['is_completed']) $pending++; else $completed++; 
        }
        
        // Hitung Persentase
        $percent = ($total > 0) ? round(($completed / $total) * 100) : 0;

        if ($pending > 0) $statusMsg = "Ada $pending tugas menunggu hari ini.";
        else $statusMsg = "Semua tugas beres. Relax! ✨";
    ?>

    <div class="header-section">
        <h1 class="greeting"><?= $timeGreet ?>, <?= $userName ?>!</h1>
        <p class="sub-greeting"><?= $statusMsg ?></p>

        <div class="progress-container">
            <div class="progress-info">
                <span>Progress Harian</span>
                <span><?= $percent ?>%</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" style="width: <?= $percent ?>%"></div>
            </div>
        </div>
    </div>

    <ul>
        <?php if (!empty($todos)): ?>
            <?php foreach ($todos as $todo): ?>
                <?php 
                    $deadline = $todo['deadline'];
                    $dText = "No Deadline";
                    $dClass = "dl-neutral";
                    
                    if ($deadline) {
                        $now = new DateTime(); $now->setTime(0,0,0);
                        $dateDl = new DateTime($deadline); $dateDl->setTime(0,0,0);
                        $diff = $now->diff($dateDl);
                        $days = $diff->days;
                        $isPast = $diff->invert;

                        if ($todo['is_completed']) {
                            $dClass = "dl-safe"; $dText = "Selesai";
                        } elseif ($isPast) {
                            $dClass = "dl-danger"; $dText = "Telat $days hari";
                        } elseif ($days == 0) {
                            $dClass = "dl-warn"; $dText = "Hari ini!";
                        } elseif ($days <= 3) {
                            $dClass = "dl-warn"; $dText = "$days hari lagi";
                        } else {
                            $dClass = "dl-safe"; $dText = "$days hari lagi";
                        }
                    }

                    $cat = $todo['category'] ?? 'Teori';
                    $catClass = ($cat == 'Praktek') ? 'cat-praktek' : 'cat-teori';
                ?>

                <li class="task-item">
                    <div class="task-main">
                        <span class="category-pill <?= $catClass ?>"><?= htmlspecialchars($cat) ?></span>
                        <span class="task-title <?= $todo['is_completed'] ? 'done' : '' ?>">
                            <?= htmlspecialchars($todo['task']) ?>
                        </span>
                        
                        <?php if(!empty($todo['description'])): ?>
                            <span class="task-desc"><?= htmlspecialchars($todo['description']) ?></span>
                        <?php endif; ?>

                        <div class="deadline-info <?= $dClass ?>">
                            <i class="far fa-clock"></i> <?= $dText ?>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <?php if (!$todo['is_completed']): ?>
                            <a href="?action=complete&id=<?= $todo['id'] ?>" class="icon-btn btn-done" title="Selesai">
                                <i class="fas fa-check"></i>
                            </a>
                        <?php endif; ?>
                        
                        <button onclick="openEditModal(
                            '<?= $todo['id'] ?>', 
                            '<?= htmlspecialchars($todo['task'], ENT_QUOTES) ?>', 
                            '<?= $todo['deadline'] ?>',
                            '<?= htmlspecialchars($todo['category'] ?? 'Teori', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($todo['description'] ?? '', ENT_QUOTES) ?>'
                        )" class="icon-btn btn-edit" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </button>

                        <a href="?action=delete&id=<?= $todo['id'] ?>" onclick="return confirm('Hapus tugas ini?')" class="icon-btn btn-del" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; padding:40px 0; color:var(--text-light);">
                <i class="fas fa-rocket" style="font-size:48px; margin-bottom:15px; opacity:0.5;"></i>
                <p>Belum ada tugas. Siap untuk mulai?</p>
            </div>
        <?php endif; ?>
    </ul>

    <div class="new-task-zone">
        <div class="zone-title"><i class="fas fa-plus-circle" style="color:var(--primary);"></i> Buat Tugas Baru</div>
        <form method="POST" action="?action=add">
            <input type="text" name="task" class="input-glass" placeholder="Judul tugas..." required>
            
            <div class="row-inputs">
                <select name="category" class="input-glass">
                    <option value="Teori">📚 Teori</option>
                    <option value="Praktek">💻 Praktek</option>
                </select>
                <input type="date" name="deadline" class="input-glass" required>
            </div>

            <textarea name="description" class="input-glass" placeholder="Deskripsi singkat (Opsional)" rows="2"></textarea>
            
            <button type="submit" class="submit-glass">Simpan Tugas</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal-overlay">
    <div class="modal-glass">
        <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
            <h3 style="margin:0; font-size:18px;">Edit Tugas</h3>
            <button onclick="closeEditModal()" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
        </div>
        
        <form method="POST" action="?action=update">
            <input type="hidden" name="id" id="edit_id">
            
            <label style="font-size:12px; font-weight:bold; color:var(--text-light);">Judul</label>
            <input type="text" name="task" id="edit_task" class="input-glass" required>

            <div class="row-inputs">
                <div style="width:100%">
                    <label style="font-size:12px; font-weight:bold; color:var(--text-light);">Kategori</label>
                    <select name="category" id="edit_category" class="input-glass">
                        <option value="Teori">Teori</option>
                        <option value="Praktek">Praktek</option>
                    </select>
                </div>
                <div style="width:100%">
                    <label style="font-size:12px; font-weight:bold; color:var(--text-light);">Deadline</label>
                    <input type="date" name="deadline" id="edit_deadline" class="input-glass" required>
                </div>
            </div>

            <label style="font-size:12px; font-weight:bold; color:var(--text-light);">Deskripsi</label>
            <textarea name="description" id="edit_description" class="input-glass" rows="3"></textarea>
            
            <button type="submit" class="submit-glass">Update Perubahan</button>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, task, deadline, category, description) {
        document.getElementById('editModal').style.display = 'flex';
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_task').value = task;
        document.getElementById('edit_deadline').value = deadline;
        document.getElementById('edit_category').value = category;
        document.getElementById('edit_description').value = description;
    }
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    window.onclick = function(e) {
        if(e.target == document.getElementById('editModal')) closeEditModal();
    }
</script>

</body>
</html>