<?php

// Сообщения валидации на русском языке (используемые в проекте правила)
return [
    'accepted' => 'Поле :attribute должно быть принято.',
    'boolean' => 'Поле :attribute должно иметь значение «да» или «нет».',
    'between' => [
        'numeric' => 'Поле :attribute должно быть между :min и :max.',
        'string' => 'Длина поля :attribute должна быть от :min до :max символов.',
    ],
    'date' => 'Поле :attribute должно быть датой.',
    'different' => 'Поля :attribute и :other должны различаться.',
    'digits' => 'Поле :attribute должно содержать :digits цифр.',
    'email' => 'Поле :attribute должно быть корректным email-адресом.',
    'exists' => 'Выбранное значение поля :attribute не найдено.',
    'in' => 'Выбранное значение поля :attribute некорректно.',
    'integer' => 'Поле :attribute должно быть целым числом.',
    'max' => [
        'numeric' => 'Поле :attribute не может быть больше :max.',
        'string' => 'Поле :attribute не может быть длиннее :max символов.',
    ],
    'min' => [
        'numeric' => 'Поле :attribute должно быть не меньше :min.',
        'string' => 'Поле :attribute должно быть не короче :min символов.',
    ],
    'not_in' => 'Выбранное значение поля :attribute некорректно.',
    'numeric' => 'Поле :attribute должно быть числом.',
    'required' => 'Поле :attribute обязательно для заполнения.',
    'string' => 'Поле :attribute должно быть строкой.',
    'unique' => 'Такое значение поля :attribute уже существует.',
    'url' => 'Поле :attribute должно быть корректной ссылкой.',

    'attributes' => [
        'email' => 'Email',
        'password' => 'Пароль',
        'name' => 'Название',
        'parent_id' => 'Родительский жанр',
        'country_id' => 'Страна',
        'category_id' => 'Жанр',
        'duration' => 'Длительность',
        'year_of_issue' => 'Год выпуска',
        'age' => 'Возрастное ограничение',
        'link_img' => 'Ссылка на постер',
        'link_kinopoisk' => 'Ссылка на Кинопоиск',
        'link_video' => 'Ссылка на видео',
    ],
];
