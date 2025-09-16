<?php

namespace common\models;

use yii\db\ActiveRecord;

class Translator extends ActiveRecord
{
    const SCHEDULE_WEEKDAYS = 'wd';
    const SCHEDULE_WEEKENDS = 'we';

    public static function tableName(): string
    {
        return '{{translators}}';
    }

    public static function getAllSchedules(): array
    {
        return [
            self::SCHEDULE_WEEKDAYS => 'Будни', 
            self::SCHEDULE_WEEKENDS => 'Выходные',
        ];
    }

    public function rules()
    {
        return [
            [['name', 'surname'], 'trim'],
            [['name', 'surname'], 'required'],
            [['name', 'surname'], 'string', 'min' => 3, 'max' => 255],
            // ['schedule', 'string', 'min' => 2],
            ['schedule', 'in', 'range' => [self::SCHEDULE_WEEKDAYS, self::SCHEDULE_WEEKENDS]],
            ['schedule', 'default', 'value' => null],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'schedule' => 'Расписание',
        ];
    }
}