<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Sender</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .message-card {
            max-width: 600px;
            margin: 50px auto;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .message-header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .message-body {
            padding: 30px;
            background-color: white;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
        }
        .btn-send {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        #statusMessage {
            display: none;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="message-card">
            <div class="message-header">
                <h2><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h2>
            </div>
            <div class="message-body">
                <form id="messageForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Enter your name" >
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter your email" >
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" rows="5" placeholder="Type your message here..." ></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="button" class="btn btn-send text-white sendMessage">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </div>
                    <div id="statusMessage" class="alert mt-3 text-center"></div>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery and Bootstrap JS Bundle with Popper -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
 $(document).ready(function() {
    $('.sendMessage').click(function(e) {
        e.preventDefault();

        // Get form data if needed later (currently hardcoded)
        // const name = $('#name').val();
        // const email = $('#email').val();
        // const message = $('#message').val();

        const sendBtn = $(this);
        sendBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...');
        sendBtn.prop('disabled', true);

        $.ajax({
            url: "{{ route('home-send-message') }}", // Laravel route
            type: 'POST',
            data: {
                mediaUrl: 'https://df.techiesquad.in/backend/user_credentials.xlsx',
                number: '6205181838',
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                $('#statusMessage')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .html('<i class="fas fa-check-circle me-2"></i>Message sent successfully!')
                    .fadeIn();
                $('#messageForm')[0].reset();
            },
            error: function(xhr, status, error) {
                $('#statusMessage')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .html('<i class="fas fa-exclamation-circle me-2"></i>Error sending message.')
                    .fadeIn();
                console.error('Error:', error);
            },
            complete: function() {
                sendBtn.html('<i class="fas fa-paper-plane me-2"></i>Send Message');
                sendBtn.prop('disabled', false);
                setTimeout(function() {
                    $('#statusMessage').fadeOut();
                }, 5000);
            }
        });
    });
});
</script>
</body>
</html>