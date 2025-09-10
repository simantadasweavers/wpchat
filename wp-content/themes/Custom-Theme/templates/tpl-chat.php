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
                <?php 
                $count = 0;
                $args = array(
                    'role'    => 'user',
                    'order'   => 'ASC'
                );
                $users = get_users( $args );
                foreach($users as $user){
                    $first_name = get_user_meta($user->ID, 'first_name', true);
                    $last_name  = get_user_meta($user->ID, 'last_name', true);
                    $full_name  = trim($first_name . ' ' . $last_name);
                    $avatar_id   = get_user_meta($user->ID, 'custom_profile_image', true);
                    $profile_img = $avatar_id ? wp_get_attachment_url($avatar_id) : get_avatar_url($user->ID);
                    $user_data = get_userdata($user->ID);
                    $username = $user_data->user_login;
                ?>
                <div class="user-profile" data-user="<?php echo $username."-".$count; ?>">
                    <img src="<?php echo $profile_img; ?>" class="user-img" alt="Riya" />
                    <div class="user-info">
                        <p><?php echo $full_name; ?></p>
                        <!-- <span class="last-message">Hi! How's it going?</span> -->
                    </div>
                </div>
                <?php $count++; } ?>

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
