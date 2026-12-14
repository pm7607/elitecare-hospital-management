<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../connection.php");

// Check if user is logged in and is a doctor
if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'd') { 
    header("Location: ../login.php"); 
    exit(); 
}

$useremail = $_SESSION['user'];
$userfetch = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'")->fetch_assoc();
$docid = $userfetch['docid'];
$username = $userfetch['docname'];

// Get selected patient id if set
$selected_patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : null;

// જો કોઈ દર્દી સાથે ચેટ ઓપન કરવામાં આવે, તો તે દર્દીના બધા અનસીન મેસેજને 'read' (Seen) કરી દો
if ($selected_patient_id) {
    $update_seen = $database->prepare("UPDATE messages SET status = 'read' WHERE sender_id = ? AND receiver_id = ? AND status != 'read'");
    $update_seen->bind_param("ii", $selected_patient_id, $docid); 
    $update_seen->execute();
}

// Handle message sending if form is submitted by doctor
if (isset($_POST['send_message']) && isset($_POST['patient_id'])) {
    $patient_id = (int)$_POST['patient_id'];
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        $stmt = $database->prepare("INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (?, ?, ?, 'unread')");
        $stmt->bind_param("iis", $docid, $patient_id, $message);
        $stmt->execute();
        $stmt->close();
        
        header("Location: messages.php?patient_id=" . $patient_id);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Messages - EliteCare</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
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
            padding: 24px 36px;
            max-width: 100%;
            width: 100%;
            margin: 0;
            box-sizing: border-box;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* WhatsApp Style Chat Layout */
        .chat-container {
            display: grid;
            grid-template-columns: 340px 1fr;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            height: calc(100vh - 140px);
        }

        .patient-list {
            border-right: 1px solid #e2e8f0;
            overflow-y: auto;
            background: #ffffff;
        }

        .list-header {
            padding: 15px 20px;
            font-size: 14px;
            font-weight: 700;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .patient-item {
            padding: 12px 18px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #334155;
            transition: background 0.2s;
        }

        .patient-item:hover, .patient-item.active {
            background: #f1f5f9;
        }

        .patient-info {
            flex: 1;
            min-width: 0;
            padding-right: 10px;
        }

        .patient-info h4 {
            margin: 0 0 3px 0;
            font-size: 15px;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .patient-info p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .patient-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .chat-time {
            font-size: 11px;
            color: #94a3b8;
        }

        /* WhatsApp Unread Badge */
        .unread-badge {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            min-width: 18px;
            text-align: center;
        }

        .patient-item.has-unread .unread-badge {
            background-color: #ef4444; /* લાલ કલર જ્યારે નવો મેસેજ આવ્યો હોય */
        }

        .patient-item.has-unread h4 {
            font-weight: 700;
            color: #0f172a;
        }

        .chat-box {
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            height: 100%;
        }

        .chat-header {
            padding: 15px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 16px;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mobile-back-btn {
            display: none;
            text-decoration: none;
            color: #2563eb;
            font-size: 14px;
            font-weight: 600;
            align-items: center;
            gap: 5px;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .message {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.4;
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
            background: #2563eb;
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 2px;
        }

        .message-time {
            font-size: 10px;
            margin-top: 4px;
            text-align: right;
            opacity: 0.8;
        }

        .chat-input-area {
            padding: 15px 20px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
        }

        .chat-input-area input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .chat-input-area button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 0 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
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

        @media (max-width: 768px) {
            .top-bar { padding: 12px 16px; }
            .content-body { padding: 10px !important; }
            .chat-container { grid-template-columns: 1fr !important; height: calc(100vh - 110px) !important; border-radius: 8px; }

            <?php if ($selected_patient_id): ?>
                .patient-list { display: none !important; }
                .chat-box { display: flex !important; }
                .mobile-back-btn { display: inline-flex !important; }
            <?php else: ?>
                .patient-list { display: block !important; width: 100%; }
                .chat-box { display: none !important; }
            <?php endif; ?>

            .message { max-width: 85% !important; }
            .chat-input-area { padding: 10px; }
            .chat-input-area button { padding: 0 14px; }
            .date-badge { display: none; }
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
        <?php include('sidebar.php');?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Patient Messages</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="content-body">
                <div class="chat-container">
                    <!-- Left: Patient List -->
                    <div class="patient-list">
                        <div class="list-header">All Chats</div>
                        <?php
                        // WhatsApp Style Query: સૌથી છેલ્લે મેસેજ થયો હોય તે દર્દી ઉપર આવશે
                        $patients_query = $database->query("
                            SELECT 
                                p.pid, 
                                p.pname, 
                                p.pemail,
                                MAX(m.timestamp) as last_msg_time,
                                (SELECT message FROM messages WHERE (sender_id = p.pid AND receiver_id = '$docid') OR (sender_id = '$docid' AND receiver_id = p.pid) ORDER BY timestamp DESC LIMIT 1) as last_message,
                                (SELECT COUNT(*) FROM messages WHERE sender_id = p.pid AND receiver_id = '$docid' AND (status = 'unread' OR status = '0')) as unread_count
                            FROM patient p
                            LEFT JOIN messages m ON (p.pid = m.sender_id AND m.receiver_id = '$docid') OR (m.sender_id = '$docid' AND m.receiver_id = p.pid)
                            GROUP BY p.pid, p.pname, p.pemail
                            ORDER BY last_msg_time DESC, p.pname ASC
                        ");
                        
                        if ($patients_query && $patients_query->num_rows > 0) {
                            while($patient = $patients_query->fetch_assoc()) {
                                $patient_id = $patient['pid'];
                                $unreadCount = (int)$patient['unread_count'];
                                $activeClass = ($selected_patient_id == $patient_id) ? 'active' : '';
                                $hasUnreadClass = ($unreadCount > 0) ? 'has-unread' : '';
                                
                                // છેલ્લો મેસેજ અને સમય ગોઠવવો
                                $lastMsgText = !empty($patient['last_message']) ? htmlspecialchars($patient['last_message']) : 'No conversation yet';
                                $formattedTime = !empty($patient['last_msg_time']) ? date('h:i A', strtotime($patient['last_msg_time'])) : '';

                                echo "<a href='messages.php?patient_id=".(int)$patient_id."' class='patient-item $activeClass $hasUnreadClass'>
                                        <div class='patient-info'>
                                            <h4>".htmlspecialchars($patient['pname'])."</h4>
                                            <p>$lastMsgText</p>
                                        </div>
                                        <div class='patient-meta'>";
                                            if(!empty($formattedTime)) {
                                                echo "<span class='chat-time'>$formattedTime</span>";
                                            }
                                            if ($unreadCount > 0) {
                                                echo "<span class='unread-badge'>$unreadCount</span>";
                                            }
                                echo "  </div>
                                     </a>";
                            }
                        } else {
                            echo "<p style='padding: 20px; text-align: center; color: #64748b;'>No patients found.</p>";
                        }
                        ?>
                    </div>

                    <!-- Right: Chat Box -->
                    <div class="chat-box">
                        <?php if ($selected_patient_id): 
                            $pat_stmt = $database->prepare("SELECT pname FROM patient WHERE pid=?");
                            $pat_stmt->bind_param("i", $selected_patient_id);
                            $pat_stmt->execute();
                            $pat_data = $pat_stmt->get_result()->fetch_assoc();
                        ?>
                            <div class="chat-header">
                                <div>
                                    <i class="fas fa-user-circle" style="margin-right: 8px; color: #2563eb;"></i> 
                                    <?php echo htmlspecialchars($pat_data['pname'] ?? ''); ?>
                                </div>
                                <a href="messages.php" class="mobile-back-btn">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>

                            <div class="chat-messages" id="chatMessages">
                                <?php
                                $msg_stmt = $database->prepare("SELECT * FROM messages 
                                                                WHERE (sender_id = ? AND receiver_id = ?) 
                                                                   OR (sender_id = ? AND receiver_id = ?) 
                                                            ORDER BY timestamp ASC");
                                $msg_stmt->bind_param("iiii", $docid, $selected_patient_id, $selected_patient_id, $docid);
                                $msg_stmt->execute();
                                $msg_res = $msg_stmt->get_result();

                                if ($msg_res && $msg_res->num_rows > 0) {
                                    while($msg = $msg_res->fetch_assoc()) {
                                        $msgClass = ($msg['sender_id'] == $docid) ? 'sent' : 'received';
                                        $msgTime = isset($msg['timestamp']) ? date('h:i A', strtotime($msg['timestamp'])) : '';
                                        echo "<div class='message $msgClass'>
                                                <div>".htmlspecialchars($msg['message'])."</div>
                                                <div class='message-time'>".htmlspecialchars($msgTime)."</div>
                                             </div>";
                                    }
                                } else {
                                    echo "<p style='text-align: center; color: #94a3b8; margin-top: 20px;'>No conversation yet with this patient. Send a message below!</p>";
                                }
                                ?>
                            </div>

                            <!-- Reply Form -->
                            <form action="" method="POST" class="chat-input-area">
                                <input type="hidden" name="patient_id" value="<?php echo (int)$selected_patient_id; ?>">
                                <input type="text" name="message" placeholder="Type your message..." autocomplete="off" required>
                                <button type="submit" name="send_message"><i class="fas fa-paper-plane"></i> Send</button>
                            </form>
                        <?php else: ?>
                            <div class="no-chat-selected">
                                <p><i class="fas fa-comments" style="font-size: 40px; display: block; margin-bottom: 10px; color: #cbd5e1;"></i> Select a patient from the list to start messaging.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const chatBox = document.getElementById('chatMessages');
        if(chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    </script>
</body>
</html>