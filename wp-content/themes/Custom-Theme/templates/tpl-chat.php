<?php 
// Template Name: Chat Dashboard

if ( ! is_user_logged_in() ) {
    wp_redirect( wp_login_url() );
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Chat Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/styles.css">
</head>
<body>
    <!-- Main container -->
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Chats</h3>
            </div>
            <div class="user-list">
                <div class="user-profile active" data-user="riya">
                    <img src="https://images.pexels.com/photos/712513/pexels-photo-712513.jpeg" class="user-img" alt="Riya" />
                    <div class="user-info">
                        <p>Riya</p>
                        <span class="last-message">Hi! How's it going?</span>
                    </div>
                </div>
                <!-- <div class="user-profile" data-user="john">
                    <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" class="user-img" alt="John Lewis" />
                    <div class="user-info">
                        <p>John Lewis</p>
                        <span class="last-message">Hey, got a minute?</span>
                    </div>
                </div>
                <div class="user-profile" data-user="alex">
                    <img src="https://images.pexels.com/photos/1212984/pexels-photo-1212984.jpeg" class="user-img" alt="Alex" />
                    <div class="user-info">
                        <p>Alex</p>
                        <span class="last-message">What's up? Let's catch up!</span>
                    </div>
                </div>
                <div class="user-profile" data-user="sara">
                    <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" class="user-img" alt="Sara" />
                    <div class="user-info">
                        <p>Sara</p>
                        <span class="last-message">Thanks for the help earlier!</span>
                    </div>
                </div> -->
                <!-- Add more user profiles as needed -->
            </div>
        </div>

        <!-- Chat container -->
        <div class="chat-container">
            <!-- msg-header section -->
            <div class="msg-header">
                <div class="container1">
                    <img id="chat-user-img" src="https://images.pexels.com/photos/712513/pexels-photo-712513.jpeg" class="msgimg" alt="Riya" />
                    <div class="active">
                        <p id="chat-user-name">Riya</p>
                    </div>
                </div>
            </div>

            <!-- Chat inbox -->
            <div class="chat-page">
                <div class="msg-inbox">
                    <div class="chats">
                        <!-- Message container -->
                        <div class="msg-page" id="chat-messages">
                            
                            <!-- Chat for Sara -->
                            <div class="chat-content" data-user="sara" style="display: none;">
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="chat-content" data-user="alex" style="display: none;">
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="chat-content" data-user="john" style="display: none;">
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="chat-content" data-user="riya" style="display: none;">
                                <div class="received-chats">
                                    <div class="received-chats-img">
                                        <img src="https://images.pexels.com/photos/1642228/pexels-photo-1642228.jpeg" alt="Sara" />
                                    </div>
                                    <div class="received-msg">
                                        <div class="received-msg-inbox">
                                            <p>Thank you so much for your advice yesterday. It really helped!</p>
                                            <span class="time">14:45 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="outgoing-chats">
                                    <div class="outgoing-chats-img">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="You" />
                                    </div>
                                    <div class="outgoing-msg">
                                        <div class="outgoing-chats-msg">
                                            <p>You're welcome! Glad I could help.</p>
                                            <span class="time">14:50 PM | Sep 9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <!-- msg-bottom section -->
                    <div class="msg-bottom">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Write message..." />
                            <span class="input-group-text send-icon">
                                <i class="bi bi-send"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.user-profile').forEach(profile => {
            profile.addEventListener('click', () => {
                // Remove active class from all profiles
                document.querySelectorAll('.user-profile').forEach(p => p.classList.remove('active'));
                // Add active class to clicked profile
                profile.classList.add('active');

                // Get user ID
                const userId = profile.getAttribute('data-user');
                // Update chat header
                const userName = profile.querySelector('.user-info p').textContent;
                const userImg = profile.querySelector('.user-img').src;
                document.getElementById('chat-user-name').textContent = userName;
                document.getElementById('chat-user-img').src = userImg;
                document.getElementById('chat-user-img').alt = userName;

                // Show/hide chat content
                document.querySelectorAll('.chat-content').forEach(chat => {
                    chat.style.display = chat.getAttribute('data-user') === userId ? 'block' : 'none';
                });

                // Scroll to bottom of chat
                const msgPage = document.getElementById('chat-messages');
                msgPage.scrollTop = msgPage.scrollHeight;
            });
        });
    </script>
</body>
</html>
