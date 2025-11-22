<?php include 'header.php'; ?>
<main class="container page">
    <h2>Contact Form</h2>
    <?php if(!empty($_GET['sent']) && $_GET['sent']==='1'): ?>
    <p class="success">Your message has been sent sucessfully. Thank you!</p>
    <?php  endif; ?>

    <form action="contact_process.php" method="post" class="contact-form">
        <label>Name
            <input type="text" name="name" required>
        </label>

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label>Subject
            <input type="text" name="subject" required>
        </label>

        <label>Message
            <textarea name="message" rows="6" required></textarea> 
        </label>

        <button type="submit" class="btn">Send</button>
    </form>
</main>

<?php include 'footer.php'; ?>

