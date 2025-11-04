<?php
/**
 * Red Contacts
 * @package Postali Parent
 * @author Postali LLC
 */
$phone = get_field('illinois_main_phone', 'options');
$email = get_field('global_email', 'options');
$spphone = get_field('springfield_main_phone', 'options');
?>
<section id="red-contact">
    <a href="tel:<?php echo $phone; ?>" id="red-contact_phone" title="Call Staver Accident Injury Lawyers, P.C."><?php echo $phone; ?></a>
    <a href="mailto:<?php echo $email; ?>" id="red-contact_email" title="Email Staver Accident Injury Lawyers, P.C."><?php echo $email; ?></a>
    <a href="javascript:StartNgageChat();" id="red-contact_chat" title="Chat with Staver Accident Injury Lawyers, P.C.">Online Chat</a>
</section>

<section id="red-contact-mobile">
    <a href="tel:<?php echo $phone; ?>" id="red-contact_phone" title="Call Staver Accident Injury Lawyers, P.C.">Call</a>
    <a href="mailto:<?php echo $email; ?>" id="red-contact_email" title="Email Staver Accident Injury Lawyers, P.C.">Email</a>
    <a href="javascript:StartNgageChat();" id="red-contact_chat" title="Chat with Staver Accident Injury Lawyers, P.C.">Chat</a>
</section>