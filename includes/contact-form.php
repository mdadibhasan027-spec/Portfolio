<?php $old = $old ?? []; $errors = $errors ?? []; ?>
<form class="form" method="post" action="/contact/#form" id="form">
<?php foreach ([['name','Your name','text','name',true],['email','Work email','email','email',true],['company','Company (optional)','text','organization',false]] as [$n,$l,$t,$ac,$req]): ?>
  <div class="field">
    <label for="f-<?= $n ?>"><?= $l ?></label>
    <input id="f-<?= $n ?>" name="<?= $n ?>" type="<?= $t ?>" autocomplete="<?= $ac ?>" maxlength="150" value="<?= e($old[$n] ?? '') ?>"<?= $req ? ' required' : '' ?><?= isset($errors[$n]) ? ' aria-invalid="true" aria-describedby="e-'.$n.'"' : '' ?>>
<?php if (isset($errors[$n])): ?>    <p class="error" id="e-<?= $n ?>"><?= e($errors[$n]) ?></p>
<?php endif ?>
  </div>
<?php endforeach ?>
  <div class="field">
    <label for="f-message">What do you need?</label>
    <textarea id="f-message" name="message" rows="5" maxlength="5000" required aria-describedby="h-message<?= isset($errors['message']) ? ' e-message' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= e($old['message'] ?? '') ?></textarea>
    <p class="hint" id="h-message">The data or product you have in mind, where it comes from, and any deadline.</p>
<?php if (isset($errors['message'])): ?>    <p class="error" id="e-message"><?= e($errors['message']) ?></p>
<?php endif ?>
  </div>
  <div class="hp" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
  <button class="button" type="submit">Send enquiry</button>
  <p class="hint">We use these details only to answer you. See the <a href="/privacy/">privacy policy</a>.</p>
</form>
