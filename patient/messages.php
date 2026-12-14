<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');

// Allow only Patient ('p') to access this page
if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];

// 1. Fetch patient details first to reliably get $pid and $username
$stmt_user = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$stmt_user->bind_param("s", $useremail); 
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $userfetch = $result_user->fetch_assoc();
    $pid = $userfetch["pid"];
    $username = $userfetch["pname"];
} else {
    header("Location: ../logout.php");
    exit();
}

// Select doctor from GET parameter if set
$selected_doc_id = isset($_GET['docid']) ? (int)$_GET['docid'] : null;

// જો કોઈ ડૉક્ટર સાથે ચેટ ઓપન કરવામાં આવે, તો તે ડૉક્ટરના બધા અનસીન મેસેજને 'read' (Seen) કરી દો
if ($selected_doc_id) {
    $update_seen = $database->prepare("UPDATE messages SET status = 'read' WHERE sender_id = ? AND receiver_id = ? AND status != 'read'");
    $update_seen->bind_param("ii", $selected_doc_id, $pid); 
    $update_seen->execute();
}

// મેસેજ મોકલવા માટે
if(isset($_POST['send'])) {
    $receiver = (int)$_POST['docid'];
    $msg = trim($_POST['msg']);
    if (!empty($msg)) {
        // નવો મેસેજ મોકલતી વખતે તેનું સ્ટેટસ 'unread' રાખો
        $stmt = $database->prepare("INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (?, ?, ?, 'unread')");
        $stmt->bind_param("iis", $pid, $receiver, $msg); 
        $stmt->execute();
    }
    header("Location: messages.php?docid=" . $receiver);
    exit();
}

/* 
  વૉટ્સએપ શૈલી - છેલ્લી ચેટ સૌથી ઉપર લાવવા માટે SQL Query
*/
$sql_doctors = "SELECT d.docid, d.docname, 
                MAX(m.timestamp) as max_time,
                (SELECT message FROM messages 
                 WHERE (sender_id = d.docid AND receiver_id = ?) 
                    OR (sender_id = ? AND receiver_id = d.docid) 
                 ORDER BY timestamp DESC LIMIT 1) as last_msg,
                (SELECT COUNT(*) FROM messages 
                 WHERE sender_id = d.docid AND receiver_id = ? AND (status = 'unread' OR status = '0')) as unread_count
                FROM doctor d
                LEFT JOIN messages m 
                ON (m.sender_id = d.docid AND m.receiver_id = ?) 
                OR (m.sender_id = ? AND m.receiver_id = d.docid)
                GROUP BY d.docid, d.docname
                ORDER BY max_time DESC, d.docname ASC";

$doc_stmt = $database->prepare($sql_doctors);
$doc_stmt->bind_param("iiiii", $pid, $pid, $pid, $pid, $pid);
$doc_stmt->execute();
$doctors = $doc_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body { 
            margin: 0; 
            padding: 0; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background: #f8fafc; 
            color: #334155; 
            min-height: 100vh;
        }

        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
            position: relative;
        }

        .main-content { 
            flex: 1; 
            width: 100%; 
            display: flex; 
            flex-direction: column; 
            min-width: 0;
        }

        /* EXACT DARK BLUE Header Background & Layout matching other pages */
        .page-header { 
            position: sticky !important; 
            top: 0 !important; 
            z-index: 100 !important; 
            background-color: #01091d !important; 
            background: #01091d !important; 
            display: flex !important; 
            justify-content: space-between !important; 
            align-items: center !important; 
            padding: 16px 44px !important; 
            border-radius: 0 !important; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important; 
            width: 100% !important; 
            box-sizing: border-box !important;
        }

        .header-left { 
            display: flex !important; 
            align-items: center !important; 
            gap: 16px !important; 
            visibility: visible !important;
        }

        body .dashboard-container .page-header .header-left h1.page-title {
            color: #ffffff !important;
            font-size: 20px !important;
            font-weight: 800 !important;
            letter-spacing: 0.5px !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            visibility: visible !important;
            opacity: 1 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5) !important;
        }
        .page-title i { color: #2563eb !important; }

        .header-right { 
            display: flex !important; 
            align-items: center !important; 
            gap: 16px !important; 
        }
        
        .date-badge { 
            background: #ffffff !important; 
            padding: 6px 14px !important; 
            border-radius: 999px !important; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
            border: 1px solid #e2e8f0; 
            font-weight: 600; 
            font-size: 12px; 
            color: #334155 !important; 
            display: flex !important; 
            align-items: center !important; 
        }
        .date-badge i { color: #2563eb !important; margin-right: 5px; }

        .header-icons { 
            display: flex !important; 
            align-items: center !important; 
            gap: 10px !important; 
        }
        
        .icon-btn { 
            background: rgba(255, 255, 255, 0.15) !important; 
            color: #fff !important; 
            width: 38px !important; 
            height: 38px !important; 
            border-radius: 50% !important; 
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            text-decoration: none !important; 
            border: 1px solid rgba(255, 255, 255, 0.25) !important; 
            font-size: 14px !important; 
            box-sizing: border-box !important; 
        }
        .icon-btn:hover { 
            background: rgba(255, 255, 255, 0.25) !important; 
        }

        .content-body {
            padding: 32px 44px;
            width: 100%;
            box-sizing: border-box;
            flex: 1;
            display: flex;
            flex-direction: column;
            max-width: 1400px;
            margin: 0 auto;
        }

        .chat-container {
            display: grid;
            grid-template-columns: 340px 1fr;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            height: calc(100vh - 170px);
        }

        .doctor-list {
            border-right: 1px solid #e2e8f0;
            overflow-y: auto;
            background: #ffffff;
        }

        .list-header {
            padding: 16px 20px;
            font-size: 12px;
            font-weight: 700;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* WhatsApp Style Doctor List Items */
        .doctor-item {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #334155;
            transition: background 0.2s;
        }

        .doctor-item:hover, .doctor-item.active-chat {
            background: #f1f5f9;
        }

        .doc-info {
            flex: 1;
            min-width: 0;
            margin-right: 10px;
        }

        .doc-info h4 {
            margin: 0 0 4px 0;
            font-size: 14px;
            color: #0f172a;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .doc-info p {
            margin: 0;
            font-size: 12px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .doc-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .doc-time {
            font-size: 10px;
            color: #94a3b8;
        }

        /* WhatsApp Green Badge for Unread Messages */
        .unread-badge {
            background: #22c55e;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            border-radius: 999px;
            padding: 2px 7px;
            min-width: 18px;
            text-align: center;
            display: inline-block;
        }

        .chat-box {
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            height: 100%;
            overflow: hidden;
        }

        .chat-header {
            padding: 16px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            font-size: 15px;
            color: #0f172a;
            display: flex;
            align-items: center;
        }

        /* RESPONSIVE BACK BUTTON STYLING */
        .back-btn {
            display: none;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #334155;
            font-size: 16px;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            transition: all 0.2s ease;
        }

        .back-btn:hover {
            background: #e2e8f0;
            color: #0d9488;
        }

        .chat-messages {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .message {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.4;
            box-sizing: border-box;
            word-wrap: break-word;
        }

        .message.received {
            background: #ffffff;
            color: #334155;
            align-self: flex-start;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 2px;
        }

        .message.sent {
            background: #0d9488;
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 2px;
        }

        .message-time {
            font-size: 11px;
            margin-top: 4px;
            text-align: right;
            opacity: 0.8;
        }

        .chat-input-area {
            padding: 16px 20px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 12px;
            box-sizing: border-box;
        }

        .chat-input-area input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: #f8fafc;
            color: #1e293b;
        }

        .chat-input-area input:focus {
            border-color: #0d9488;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
        }

        .chat-input-area button {
            background: #0d9488;
            color: #ffffff;
            border: none;
            padding: 0 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25);
            white-space: nowrap;
        }

        .chat-input-area button:hover {
            background: #0f766e;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35);
        }

        .no-chat-selected {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #64748b;
            font-weight: 500;
            text-align: center;
            padding: 20px;
        }

        /* Responsive Breakpoints & Back Button Visibility */
        /* Responsive Breakpoints & Back Button Visibility */
@media (max-width: 992px) {
    .dashboard-container { 
        flex-direction: column !important; 
    }
    .content-body { 
        padding: 16px 12px !important; 
    }
    .page-header { 
        padding: 12px 16px !important; 
    }
    .chat-container { 
        grid-template-columns: 1fr !important; 
        height: calc(100vh - 120px) !important; 
    }

    /* જ્યારે કોઈ ડૉક્ટર પસંદ થયેલ હોય (selected_doc_id હોય) ત્યારે */
    <?php if ($selected_doc_id): ?>
        .doctor-list { 
            display: none !important; 
        }
        .chat-box { 
            display: flex !important; 
            width: 100% !important;
        }
        /* મોબાઇલ અને ટેબ્લેટ પર બેક બટન ફરજિયાત બતાવો */
        .chat-header .back-btn { 
            display: inline-flex !important; 
            align-items: center !important;
            justify-content: center !important;
            visibility: visible !important;
            opacity: 1 !important;
        } 
    <?php else: ?>
        .doctor-list { 
            display: block !important; 
            width: 100% !important; 
        }
        .chat-box { 
            display: none !important; 
        }
    <?php endif; ?>
}

        @media (max-width: 576px) {
            .page-title { font-size: 16px !important; }
            .date-badge { display: none !important; }
            .message { max-width: 85%; }
            .chat-input-area { padding: 10px 12px; gap: 8px; }
            .chat-input-area button { padding: 0 16px; }
            .chat-messages { padding: 16px; }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
    <link rel="stylesheet" href="../css/responsive-global.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include('sidebar.php'); ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Sticky Page Header -->
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important;">
                <div class="header-left">
                    <h1 class="page-title"><i class="fas fa-comments"></i> Doctor Messages</h1>
                </div>
                <div class="header-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <div class="header-icons">
                        <a href="profile.php" class="icon-btn" title="Profile"><i class="fas fa-user"></i></a>
                        <a href="../logout.php" class="icon-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <div class="chat-container">
                    <!-- Left: All Doctors List (Sorted by Recent Message) -->
                    <div class="doctor-list">
                        <div class="list-header">All Conversations</div>
                        <?php
                        if ($doctors && $doctors->num_rows > 0) {
                            while($doc = $doctors->fetch_assoc()) {
                                $doc_id = $doc['docid'];
                                $unread_cnt = (int)$doc['unread_count'];
                                $last_msg = $doc['last_msg'] ? $doc['last_msg'] : "Click to start chatting";
                                $time_str = $doc['max_time'] ? date('h:i A', strtotime($doc['max_time'])) : '';
                                
                                $activeClass = ($selected_doc_id == $doc_id) ? 'active-chat' : '';

                                echo "<a href='messages.php?docid=".(int)$doc_id."' class='doctor-item $activeClass'>
                                        <div class='doc-info'>
                                            <h4>Dr. ".htmlspecialchars($doc['docname'])."</h4>
                                            <p>".htmlspecialchars($last_msg)."</p>
                                        </div>
                                        <div class='doc-meta'>";
                                            if (!empty($time_str)) {
                                                echo "<span class='doc-time'>".htmlspecialchars($time_str)."</span>";
                                            }
                                            if ($unread_cnt > 0) {
                                                echo "<span class='unread-badge'>".$unread_cnt."</span>";
                                            }
                                echo "  </div>
                                     </a>";
                            }
                        } else {
                            echo "<p style='padding: 20px; text-align: center; color: #64748b;'>No doctors found.</p>";
                        }
                        ?>
                    </div>

                    <!-- Right: Chat Box -->
                    <div class="chat-box">
                        <?php if ($selected_doc_id): 
                            $doc_stmt = $database->prepare("SELECT docname FROM doctor WHERE docid=?");
                            $doc_stmt->bind_param("i", $selected_doc_id); 
                            $doc_stmt->execute();
                            $doc_data = $doc_stmt->get_result()->fetch_assoc();
                        ?>
                            <!-- Mobile Friendly Chat Header with Back Button -->
                            <div class="chat-header">
                                <a href="messages.php" class="back-btn" title="Back to Doctors List">
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                                <i class="fas fa-user-doctor" style="margin-right: 8px; color: #2563eb;"></i> 
                                <span>Dr. <?php echo htmlspecialchars($doc_data['docname'] ?? ''); ?></span>
                            </div>

                            <div class="chat-messages" id="chatMessages">
                                <?php
                                $msg_stmt = $database->prepare("SELECT * FROM messages 
                                        WHERE (sender_id = ? AND receiver_id = ?) 
                                           OR (sender_id = ? AND receiver_id = ?) 
                                        ORDER BY timestamp ASC");
                                $msg_stmt->bind_param("iiii", $pid, $selected_doc_id, $selected_doc_id, $pid); 
                                $msg_stmt->execute();
                                $msg_res = $msg_stmt->get_result();

                                if ($msg_res && $msg_res->num_rows > 0) {
                                    while($msg = $msg_res->fetch_assoc()) {
                                        $msgClass = ($msg['sender_id'] == $pid) ? 'sent' : 'received';
                                        $msgTime = isset($msg['timestamp']) ? date('h:i A', strtotime($msg['timestamp'])) : '';
                                        echo "<div class='message $msgClass'>
                                                <div>".htmlspecialchars($msg['message'])."</div>
                                                <div class='message-time'>".htmlspecialchars($msgTime)."</div>
                                               </div>";
                                    }
                                } else {
                                    echo "<p style='text-align: center; color: #94a3b8; margin-top: 20px;'>No conversation yet with this doctor. Send a message below!</p>";
                                }
                                ?>
                            </div>

                            <!-- Patient Reply Form -->
                            <form action="" method="POST" class="chat-input-area">
                                <input type="hidden" name="docid" value="<?php echo htmlspecialchars($selected_doc_id); ?>">
                                <input type="text" name="msg" placeholder="Type your message here..." autocomplete="off" required>
                                <button type="submit" name="send"><i class="fas fa-paper-plane"></i> Send</button>
                            </form>
                        <?php else: ?>
                            <div class="no-chat-selected">
                                <p><i class="fas fa-comments" style="font-size: 40px; display: block; margin-bottom: 10px; color: #cbd5e1;"></i> Select a doctor from the left list to view chat and send messages.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Auto scroll to bottom of chat
        const chatMessages = document.getElementById('chatMessages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
</body>
</html>