<?php
/** @var stdClass $newsPost */
use yii\helpers\Html;
use yii\helpers\Url;
?>

<section class="py-20 mt-20 bg-white <?= Yii::$app->controller->id . '-' . Yii::$app->controller->action->id ?>">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-4xl text-slate-800 mb-4">
            <?= Html::encode($newsPost->title) ?>
        </h1>

        <p class="text-slate-500 text-sm mb-6">
            Dipublikasikan pada <?= date("d M Y") ?> 
        </p>

        <img src="https://picsum.photos/seed/news<?= $newsPost->id ?>/1200/500"
             alt="<?= Html::encode($newsPost->title) ?>"
             class="w-full h-80 object-cover rounded-xl mb-8">

        <div class="prose prose-lg max-w-none text-slate-700">
            <p><?= nl2br(Html::encode($newsPost->body)) ?></p>
        </div>

        <div class="mt-10">
            <a href="<?= Url::to(['site/index']) ?>#berita"
               class="inline-flex items-center gap-2 bg-blue-400 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors duration-300">
               <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
            </a>
        </div>
    </div>
</section>
