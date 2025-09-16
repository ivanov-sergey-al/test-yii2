<?php

namespace frontend\controllers;

use yii\web\Controller;
use common\models\Translator;
use yii\filters\VerbFilter;
use Yii;
use yii\web\Response;

class TranslatorController extends Controller
{
    public $layout = 'vue';

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'create' => ['GET'],
                    'store' => ['POST'],
                    'work-weekdays' => ['GET'],
                    'work-weekends' => ['GET'],
                ],
            ],
        ];
    }

    public function actionCreate(): string
    {
        $schedules = Translator::getAllSchedules();
        $schedules = json_encode($schedules);

        return $this->render('create', compact('schedules'));
    }

    public function actionStore(): Response
    {
        $payload = Yii::$app->request->bodyParams;

        $translator = new Translator();
        $translator->load(Yii::$app->request->post(), '');

        if (!$translator->validate()) {
            return $this->asJson(['result' => 0, 'errors' => $translator->errors])->setStatusCode(400);
        }

        $translator->save();

        return $this->asJson(['result' => 1])->setStatusCode(201);
    }

    public function actionWorkWeekdays(): string
    {
        $title = 'Переводчики для работы в будние';
        $list = $this->getTranslatorsBySchedule(Translator::SCHEDULE_WEEKDAYS);

        return $this->render('list', compact('title', 'list'));
    }

    public function actionWorkWeekends(): string
    {
        $title = 'Переводчики для работы в выходные';
        $list = $this->getTranslatorsBySchedule(Translator::SCHEDULE_WEEKENDS);

        return $this->render('list', compact('title', 'list'));
    }

    private function getTranslatorsBySchedule(string $schedule): string
    {
        $allSchedules = Translator::getAllSchedules();

        $list = Translator::find()->where(['schedule' => $schedule])->asArray()->all();
        foreach ($list as &$item) {
            $item['schedule'] = $allSchedules[$item['schedule']] ?? '';
        }

        return json_encode($list);
    }
}