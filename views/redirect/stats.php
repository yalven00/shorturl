<?php
use yii\helpers\Html;

$this->title = 'Статистика перехода по ссылке';
?>

<div class="stats-index">
    <h1>Статистика для короткой ссылки</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5>Информация о ссылке</h5>
        </div>
        <div class="card-body">
            <p><strong>Оригинальный URL:</strong> <?= Html::a($url->original_url, $url->original_url, ['target' => '_blank']) ?></p>
            <p><strong>Короткий URL:</strong> <?= Html::a($url->getShortUrl(), $url->getShortUrl(), ['target' => '_blank']) ?></p>
            <p><strong>Код:</strong> <?= $url->short_code ?></p>
            <p><strong>Всего переходов:</strong> <?= $url->hits ?></p>
            <p><strong>Создана:</strong> <?= Yii::$app->formatter->asDatetime($url->created_at) ?></p>
        </div>
    </div>
    
    <h3>Последние переходы (до 100)</h3>
    
    <?php if (empty($logs)): ?>
        <div class="alert alert-info">Пока нет переходов по этой ссылке</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>IP адрес</th>
                    <th>User Agent</th>
                    <th>Время перехода</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $i => $log): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= Html::encode($log->ip_address) ?></td>
                    <td><small><?= Html::encode($log->user_agent) ?></small></td>
                    <td><?= Yii::$app->formatter->asDatetime($log->created_at) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <p>
        <?= Html::a('На главную', ['site/index'], ['class' => 'btn btn-primary']) ?>
    </p>
</div>