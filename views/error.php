<?php /** @var int $code */ /** @var string $message */ ?>
<div class="card narrow" style="text-align:center">
    <h1 style="font-size:3rem;margin-bottom:0"><?= (int) $code ?></h1>
    <p class="muted"><?= e($message) ?></p>
    <a class="btn btn-primary" href="/">На главную</a>
</div>
