<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'd') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];

if (isset($_POST['update'])) {
    $newname = trim($_POST['docname']);
    $newemail = trim($_POST['docemail']);
    $newnic = trim($_POST['docnic']);
    $newtel = trim($_POST['doctel']);
    $newaddr = trim($_POST['docaddress']);
    $newspec = $_POST['specialties'];
    $newpass = $_POST['docpassword'];

    $update_stmt = $database->prepare("UPDATE doctor SET docname=?, docemail=?, docnic=?, doctel=?, docaddress=?, specialties=?, docpassword=? WHERE docemail=?");
    $update_stmt->bind_param("ssssssss", $newname, $newemail, $newnic, $newtel, $newaddr, $newspec, $newpass, $useremail);
    $update_stmt->execute();

    $_SESSION['user'] = $newemail;
    header("Location: profile.php");
    exit();
}

$profile_stmt = $database->prepare("SELECT d.*, s.sname FROM doctor d LEFT JOIN specialties s ON d.specialties = s.id WHERE d.docemail = ?");
$profile_stmt->bind_param("s", $useremail);
$profile_stmt->execute();
$userfetch = $profile_stmt->get_result()->fetch_assoc();
$username = $userfetch['docname'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Doctor Profile - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: var(--font, 'Inter', sans-serif);
            background: var(--bg-page, #f8fafc);
            color: var(--text-body, #334155);
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            background: var(--bg-page, #f8fafc);
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #0f172a;
            color: #ffffff;
            padding: 18px 36px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            width: 100%;
            box-sizing: border-box;
            border-radius: 0 !important;
        }

        .top-bar a, .top-bar i, .top-bar span, .top-bar h3 {
            color: #ffffff !important;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icon-btn {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 12px;
            border-radius: 50%;
            text-decoration: none;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .date-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .content-body {
            padding: 30px 44px;
            max-width: 100%;
            width: 100%;
            box-sizing: border-box;
            margin: 0;
        }

        .profile-hero {
            background: linear-gradient(120deg, #0f172a 0%, #1e3a6f 100%);
            border-radius: 12px;
            padding: 30px 32px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .profile-hero .hero-avatar {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #6366f1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 26px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .profile-hero h2 {
            margin: 0 0 4px;
            color: #fff;
            font-size: 21px;
            font-weight: 700;
            text-align: left;
        }

        .profile-hero .hero-meta {
            color: rgba(255, 255, 255, 0.75);
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .hero-badge {
            margin-left: auto;
            background: rgba(220, 232, 225, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #fff;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .profile-details {
            background: #ffffff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .section-label {
            font-size: 12px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            margin: 0 0 18px;
            text-align: left;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 28px;
            margin-bottom: 26px;
            text-align: left;
        }

        .info-grid .info-item.full {
            grid-column: 1 / -1;
        }

        .info-item label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-item p {
            margin: 0;
            font-size: 15px;
            color: #1e293b;
            font-weight: 500;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
            word-break: break-word;
        }

        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 20px;
        }

        .form-grid .form-group.full {
            grid-column: 1 / -1;
        }

        input,
        select {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14.5px;
            color: #1e293b;
            background: #ffffff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .show-pass-row {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 8px;
            font-size: 13px;
            color: #64748b;
            text-align: left;
        }

        .show-pass-row input {
            width: auto;
        }

        .action-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }

        .btn {
            padding: 11px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        .btn-edit, .btn-save {
            background: #2563eb;
            color: white;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-edit:hover, .btn-save:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .btn-cancel {
            background: #94a3b8;
            color: white;
        }

        /* -------------------------------------------
           Responsive Mobile & Tablet View Styling
        ------------------------------------------- */
        @media (max-width: 768px) {
            .top-bar {
                padding: 12px 16px;
            }

            .date-badge {
                display: none; /* સ્પેસ બચાવવા માટે મોબાઇલ પર હાઈડ કરી છે */
            }

            .content-body {
                padding: 16px 12px !important;
            }

            .profile-hero {
                flex-direction: column !important;
                text-align: center !important;
                align-items: center !important;
                padding: 20px 16px !important;
                gap: 12px !important;
            }

            .profile-hero h2 {
                text-align: center !important;
            }

            .profile-hero .hero-meta {
                justify-content: center !important;
                flex-direction: column !important;
                gap: 6px !important;
            }

            .hero-badge {
                margin: 6px 0 0 0 !important;
            }

            .profile-details {
                padding: 20px 16px !important;
                border-radius: 12px;
            }

            .info-grid, .form-grid {
                grid-template-columns: 1fr !important; /* નાની સ્ક્રીન પર 1-કોલમ */
                gap: 16px !important;
            }

            .action-row {
                flex-direction: column-reverse !important; /* બટન્સને સ્ટેક કરવા માટે */
                gap: 10px !important;
            }

            .btn {
                width: 100% !important; /* મોબાઇલ પર ફુલ-વિડ્થ બટન્સ */
                box-sizing: border-box;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
    <link rel="stylesheet" href="../css/responsive-global.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include('sidebar.php'); ?>
        <main class="main-content">
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">My Profile</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            
            <div class="content-body">
                <?php
                $profile_initials = 'D';
                if (trim($userfetch['docname']) !== '') {
                    $pn = preg_split('/\s+/', trim($userfetch['docname']));
                    $profile_initials = strtoupper(substr($pn[0], 0, 1) . (isset($pn[1]) ? substr($pn[1], 0, 1) : ''));
                }
                ?>
                <div class="profile-hero">
                    <div class="hero-avatar"><?php echo htmlspecialchars($profile_initials); ?></div>
                    <div>
                        <h2>Dr. <?php echo htmlspecialchars($userfetch['docname']); ?></h2>
                        <div class="hero-meta">
                            <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($userfetch['docemail']); ?></span>
                            <?php if (!empty($userfetch['doctel'])): ?>
                                <span><i class="fas fa-phone"></i> <?php echo htmlspecialchars($userfetch['doctel']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($userfetch['sname'])): ?>
                        <div class="hero-badge"><?php echo htmlspecialchars($userfetch['sname']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="profile-details">
                    <?php if (!isset($_GET['edit'])): ?>
                        <p class="section-label">Personal Details</p>
                        <div class="info-grid">
                            <div class="info-item"><label>Name</label>
                                <p><?php echo htmlspecialchars($userfetch['docname']); ?></p>
                            </div>
                            <div class="info-item"><label>Email</label>
                                <p><?php echo htmlspecialchars($userfetch['docemail']); ?></p>
                            </div>
                            <div class="info-item"><label>NIC</label>
                                <p><?php echo htmlspecialchars($userfetch['docnic']); ?></p>
                            </div>
                            <div class="info-item"><label>Contact</label>
                                <p><?php echo htmlspecialchars($userfetch['doctel']); ?></p>
                            </div>
                            <div class="info-item full"><label>Address</label>
                                <p><?php echo htmlspecialchars($userfetch['docaddress']); ?></p>
                            </div>
                            <div class="info-item full"><label>Specialties</label>
                                <p><?php echo htmlspecialchars($userfetch['sname']); ?></p>
                            </div>
                        </div>
                        <div class="action-row">
                            <a href="profile.php?edit=true" class="btn btn-edit"><i class="fas fa-pen"></i> Edit Profile</a>
                        </div>
                    <?php else: ?>
                        <p class="section-label">Edit Personal Details</p>
                        <form method="POST">
                            <div class="form-grid">
                                <div class="form-group"><label>Name</label><input type="text" name="docname" value="<?php echo htmlspecialchars($userfetch['docname']); ?>" required></div>
                                <div class="form-group"><label>Email</label><input type="email" name="docemail" value="<?php echo htmlspecialchars($userfetch['docemail']); ?>" required></div>
                                <div class="form-group"><label>NIC Number</label><input type="text" name="docnic" maxlength="12" value="<?php echo htmlspecialchars($userfetch['docnic']); ?>"></div>
                                <div class="form-group"><label>Contact</label><input type="tel" name="doctel" maxlength="10" value="<?php echo htmlspecialchars($userfetch['doctel']); ?>"></div>
                                <div class="form-group full"><label>Address</label><input type="text" name="docaddress" value="<?php echo htmlspecialchars($userfetch['docaddress']); ?>"></div>
                                <div class="form-group full">
                                    <label>Specialties</label>
                                    <select name="specialties">
                                        <?php
                                        $spec_res = $database->query("SELECT id, sname FROM specialties");
                                        while ($spec_row = $spec_res->fetch_assoc()) {
                                            $selected = ($userfetch['specialties'] == $spec_row['id']) ? "selected" : "";
                                            echo "<option value='{$spec_row['id']}' $selected>{$spec_row['sname']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group full">
                                    <label>Password</label>
                                    <input type="password" name="docpassword" id="passInput" value="<?php echo htmlspecialchars($userfetch['docpassword']); ?>">
                                    <div class="show-pass-row">
                                        <input type="checkbox" id="showPassChk" onclick="togglePass()">
                                        <label for="showPassChk" style="text-transform:none; font-weight:500; margin:0;">Show Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="action-row">
                                <a href="profile.php" class="btn btn-cancel">Cancel</a>
                                <button type="submit" name="update" class="btn btn-save"><i class="fas fa-check"></i> Save Changes</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script>
        function togglePass() {
            var x = document.getElementById("passInput");
            x.type = (x.type === "password") ? "text" : "password";
        }
    </script>
</body>

</html>