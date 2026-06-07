<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Help & Support | Smart Campus</title>

    <!-- GLOBAL CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="main-container">

   <?php include '../layout/sidebar_user.php'; ?>

    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <div class="main-content">

        <!-- =========================================
             TOPBAR
        ========================================== -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>Help & Support</h1>

                <p>
                    Need assistance? Find answers and contact support here.
                </p>

            </div>

            <div class="profile-box">

                <i class="fa-regular fa-bell"
                style="font-size:20px;color:#64748b;"></i>

                <img src="https://i.pravatar.cc/100"
                alt="">

                <div>

                    <strong>John Doe</strong>

                    <p style="
                    font-size:13px;
                    color:#64748b;
                    margin-top:3px;">

                        Student

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             SUPPORT CARDS
        ========================================== -->

        <div class="dashboard-grid">

            <!-- CONTACT SUPPORT -->
            <div class="card">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:25px;">

                    <h2 style="font-size:24px;">

                        Contact Support

                    </h2>

                    <div class="stat-icon">

                        <i class="fa-solid fa-headset"></i>

                    </div>

                </div>

                <p style="
                color:#64748b;
                margin-bottom:25px;
                line-height:1.7;">

                    If you experience technical problems or need help
                    using the Smart Campus Room Booking system,
                    please contact our support team.

                </p>

                <!-- SUPPORT INFO -->
                <div style="
                display:flex;
                flex-direction:column;
                gap:18px;">

                    <!-- EMAIL -->
                    <div style="
                    display:flex;
                    align-items:center;
                    gap:15px;
                    padding:16px;
                    background:#f8fafc;
                    border-radius:18px;">

                        <div class="stat-icon"
                        style="
                        width:50px;
                        height:50px;
                        font-size:18px;">

                            <i class="fa-solid fa-envelope"></i>

                        </div>

                        <div>

                            <p style="
                            color:#64748b;
                            margin-bottom:5px;">

                                Email Support

                            </p>

                            <strong>
                                support@smartcampus.com
                            </strong>

                        </div>

                    </div>

                    <!-- PHONE -->
                    <div style="
                    display:flex;
                    align-items:center;
                    gap:15px;
                    padding:16px;
                    background:#f8fafc;
                    border-radius:18px;">

                        <div class="stat-icon"
                        style="
                        width:50px;
                        height:50px;
                        font-size:18px;
                        background:#eef4ff;
                        color:#2563eb;">

                            <i class="fa-solid fa-phone"></i>

                        </div>

                        <div>

                            <p style="
                            color:#64748b;
                            margin-bottom:5px;">

                                Phone Number

                            </p>

                            <strong>
                                +62 812 3456 7890
                            </strong>

                        </div>

                    </div>

                    <!-- LOCATION -->
                    <div style="
                    display:flex;
                    align-items:center;
                    gap:15px;
                    padding:16px;
                    background:#f8fafc;
                    border-radius:18px;">

                        <div class="stat-icon"
                        style="
                        width:50px;
                        height:50px;
                        font-size:18px;
                        background:#fff7ed;
                        color:#ea580c;">

                            <i class="fa-solid fa-location-dot"></i>

                        </div>

                        <div>

                            <p style="
                            color:#64748b;
                            margin-bottom:5px;">

                                Office Location

                            </p>

                            <strong>
                                Smart Campus Center
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

            <!-- FAQ -->
            <div class="card">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:25px;">

                    <h2 style="font-size:24px;">

                        Frequently Asked Questions

                    </h2>

                    <div class="stat-icon"
                    style="
                    background:#eef4ff;
                    color:#2563eb;">

                        <i class="fa-solid fa-circle-info"></i>

                    </div>

                </div>

                <!-- FAQ ITEM -->
                <div style="
                display:flex;
                flex-direction:column;
                gap:18px;">

                    <!-- FAQ 1 -->
                    <div style="
                    padding:18px;
                    border-radius:18px;
                    background:#f8fafc;">

                        <h4 style="
                        margin-bottom:10px;
                        font-size:17px;">

                            How do I book a room?

                        </h4>

                        <p style="
                        color:#64748b;
                        line-height:1.7;">

                            Open the Book Room page,
                            select your desired room,
                            choose the booking schedule,
                            and submit the reservation form.

                        </p>

                    </div>

                    <!-- FAQ 2 -->
                    <div style="
                    padding:18px;
                    border-radius:18px;
                    background:#f8fafc;">

                        <h4 style="
                        margin-bottom:10px;
                        font-size:17px;">

                            How can I cancel a booking?

                        </h4>

                        <p style="
                        color:#64748b;
                        line-height:1.7;">

                            You can cancel your booking
                            through the Booking History page
                            before the booking time begins.

                        </p>

                    </div>

                    <!-- FAQ 3 -->
                    <div style="
                    padding:18px;
                    border-radius:18px;
                    background:#f8fafc;">

                        <h4 style="
                        margin-bottom:10px;
                        font-size:17px;">

                            Why is my booking pending?

                        </h4>

                        <p style="
                        color:#64748b;
                        line-height:1.7;">

                            Bookings require approval
                            from campus administrators
                            before they are officially confirmed.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- =========================================
             SEND MESSAGE
        ========================================== -->

        <div class="card"
        style="margin-top:25px;">

            <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;">

                <div>

                    <h2 style="
                    font-size:24px;
                    margin-bottom:8px;">

                        Send a Message

                    </h2>

                    <p style="color:#64748b;">

                        Contact the support team directly from here.

                    </p>

                </div>

                <div class="stat-icon"
                style="
                background:#ecfdf5;
                color:#10b981;">

                    <i class="fa-solid fa-paper-plane"></i>

                </div>

            </div>

            <!-- FORM -->
            <form>

                <div class="dashboard-grid">

                    <!-- NAME -->
                    <div class="form-group">

                        <label>Your Name</label>

                        <input type="text"
                        class="form-control"
                        placeholder="Enter your name">

                    </div>

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label>Email Address</label>

                        <input type="email"
                        class="form-control"
                        placeholder="Enter your email">

                    </div>

                </div>

                <!-- SUBJECT -->
                <div class="form-group">

                    <label>Subject</label>

                    <input type="text"
                    class="form-control"
                    placeholder="Enter message subject">

                </div>

                <!-- MESSAGE -->
                <div class="form-group">

                    <label>Message</label>

                    <textarea
                    class="form-control"
                    rows="6"
                    placeholder="Write your message here..."
                    style="resize:none;"></textarea>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                class="btn btn-primary"
                style="
                width:220px;
                margin-top:10px;">

                    <i class="fa-solid fa-paper-plane"></i>
                    Send Message

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>