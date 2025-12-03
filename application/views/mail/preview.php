<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Preview</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <div class="row">
            <p><strong>Subject -</strong> <?= $subject; ?></p>
            <p><strong>Message -</strong> <?= $message; ?></p>
            <p><strong>To:</strong></p>
            <?php foreach($mails as $mail){?>
              <p><?= $mail; ?></p>
            <?php } ?>
          <button onclick="sendSms()">Send</button>
      </div>
    </div>
  </div>
</div>