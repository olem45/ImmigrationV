<?php include 'includes/header.php'; ?>

    <main>
        <section class="contact-form">
            <h2>Contactez-nous</h2>
            <p>Remplissez le formulaire ci-dessous pour une consultation gratuite, et nous vous répondrons dans les plus brefs délais.</p>

            <form action="traitement_form.php" method="POST">
                <label for="nom">Nom complet :</label>
                <input type="text" id="nom" name="nom" required>

                <label for="email">Adresse email :</label>
                <input type="email" id="email" name="email" required>

                <label for="sujet">Sujet :</label>
                <input type="text" id="sujet" name="sujet" required>

                <label for="message">Votre message :</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit">Envoyer le message</button>
            </form>
            
            <p class="direct-contact">
                <strong>Contact direct :</strong> <br>
                WhatsApp : <a href="https://wa.me/694879652" target="_blank">Cliquez ici pour chatter</a><br>
                Email : <a href="mailto:prestonolem@proton.me">Envoyez-nous un email</a>
            </p>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>