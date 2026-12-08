<?php
use App\Core\View;
?>
<?php if (!empty($mensagem)): ?>
    <div class="alerta-sucesso">
        <strong>Sucesso:</strong> <?= View::escapar($mensagem) ?>
    </div>
<?php endif; ?>

<?php if (!empty($erros) && is_array($erros)): ?>
    <div class="alerta-erro">
        <strong>Atenção:</strong>
        <ul style="margin: 6px 0 0 18px; padding: 0;">
            <?php foreach ($erros as $erro): ?>
                <li><?= View::escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>