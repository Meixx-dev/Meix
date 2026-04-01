<?php
// terms_conditions.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MandaCARES – Terms & Conditions</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #0f0a24;
        color: #ffffff;
        line-height: 1.8;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        padding: 40px;
        background-color: whitesmoke;
        border-radius: 12px;
        backdrop-filter: blur(6px);
        box-shadow: 0 0 25px rgba(0,0,0,0.3);
    }

    h1, h2 {
        color: black;
        margin-top: 30px;
    }

    h1 {
        text-align: center;
        font-size: 32px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    h2 {
        font-size: 20px;
        border-left: 4px solid #ffd857;
        padding-left: 10px;
        margin-bottom: 10px;
    }

    p, li {
        font-size: 16px;
        color: black;
    }

    ul {
        margin-left: 20px;
        margin-bottom: 20px;
    }

    .updated {
        text-align: center;
        font-size: 14px;
        margin-bottom: 20px;
        color: black;
    }

    /* Back button styles */
    .back-btn {
        display: inline-block;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        background: #6c6c6c;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
        margin-bottom: 30px;
        text-decoration: none;
    }

    .back-btn:hover {
        background: #0f0a24;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.4);
    }

    @media(max-width: 768px) {
        .container {
            padding: 25px;
            margin: 20px;
        }
        h1 { font-size: 26px; }
        h2 { font-size: 18px; }
        .back-btn { padding: 10px 25px; font-size: 14px; }
    }
</style>
</head>

<body>

<div class="container">

    <button type="button" class="back-btn" onclick="history.back()">
         Back
    </button>

    <h1>MandaCARES – Terms & Conditions</h1>
    <p class="updated">Last Updated: 2025</p>

    <p>Welcome to <strong>MandaCARES</strong>, a web-based community support platform for Barangay Mandalagan, Bacolod City. By accessing or using this system, you agree to the following Terms and Conditions.</p>

    <h2>1. Acceptance of Terms</h2>
    <p>By using MandaCARES, you agree to comply with these Terms. If you do not agree, you must stop using the platform immediately.</p>

    <h2>2. Eligibility</h2>
    <p>Users must be residents, donors, volunteers, or authorized personnel of Barangay Mandalagan and provide accurate information during registration.</p>

    <h2>3. User Accounts & Responsibilities</h2>
    <ul>
        <li>Keep your account credentials secure and confidential.</li>
        <li>Do not share your login details or allow unauthorized access.</li>
        <li>Provide truthful information and refrain from fraudulent activity.</li>
        <li>Respect other users; harassment, misinformation, or malicious activity is prohibited.</li>
    </ul>

    <h2>4. Donations Management</h2>
    <ul>
        <li>Follow proper procedures for donation scheduling, receiving, and distribution.</li>
        <li>All donations are tracked for transparency; some information may be publicly displayed unless anonymity is requested.</li>
        <li>Submission of fake or altered donation records is prohibited and may result in legal action.</li>
    </ul>

    <h2>5. Emergency Updates & Announcements</h2>
    <p>MandaCARES provides updates on disasters, relief distribution, medical missions, and public safety. While efforts are made to ensure accuracy, delays or errors may occur due to connectivity or other factors.</p>

    <h2>6. Data Privacy & Security</h2>
    <p>The platform adheres to the <strong>Data Privacy Act of 2012 (RA 10173)</strong>. User data is collected, stored, and used only for legitimate community support purposes. Users must not misuse or share confidential information.</p>

    <h2>7. System Use & Limitations</h2>
    <ul>
        <li>The system is provided "as is" without warranty of uninterrupted service.</li>
        <li>Technical issues, downtime, or errors may occur, and the LGU is not liable for damages caused by such events.</li>
        <li>The platform is limited to Barangay Mandalagan residents and stakeholders.</li>
    </ul>

    <h2>8. Intellectual Property</h2>
    <p>All content, designs, and materials on MandaCARES are the property of Barangay Mandalagan and cannot be copied, distributed, or used for commercial purposes without permission.</p>

    <h2>9. Prohibited Activities</h2>
    <ul>
        <li>Hacking, malware uploads, or unauthorized system access</li>
        <li>Impersonating officials or other users</li>
        <li>Using the system for political or illegal purposes</li>
        <li>Manipulating donation or beneficiary data</li>
    </ul>

    <h2>10. Account Suspension or Termination</h2>
    <p>The LGU may suspend or terminate accounts for violating these Terms, providing false information, or threatening system security.</p>

    <h2>11. Modifications to Terms</h2>
    <p>Terms may be updated at any time. Continued use of MandaCARES constitutes acceptance of the latest Terms.</p>

    <h2>12. Governing Law</h2>
    <p>These Terms are governed by the laws of the Philippines. Disputes will be resolved according to Philippine law.</p>

</div>

</body>
</html>
