<?php
// فهرست مسیرها: page => action => [کنترلر، متد]
return [
    'timeline' => ['index' => ['GoalController', 'timeline']],
    'matrix' => ['index' => ['TaskController', 'matrix']],
    'admin' => [
        'index'       => ['AdminController', 'index'],
        'deleteUser'  => ['AdminController', 'deleteUser'],
        'deleteGroup' => ['AdminController', 'deleteGroup'],
    ],
    'groups' => [
        'index'  => ['GroupController', 'index'],
        'create' => ['GroupController', 'create'],
        'join'   => ['GroupController', 'join'],
    ],
    'group' => [
        'index'  => ['GroupController', 'show'],
        'add'    => ['GroupController', 'addMember'],
        'progress' => ['GroupController', 'progress'],
        'approve' => ['GroupController', 'approve'],
        'reject'  => ['GroupController', 'reject'],
        'newCode' => ['GroupController', 'newCode'],
        'remove' => ['GroupController', 'removeMember'],
        'delete' => ['GroupController', 'delete'],
    ],
    'goals' => [
        'index'  => ['GoalController', 'index'],
        'create' => ['GoalController', 'create'],
    ],
    'goal' => [
        'index'  => ['GoalController', 'show'],
        'update' => ['GoalController', 'update'],
        'delete' => ['GoalController', 'delete'],
    ],
    'tasks' => [
        'index'  => ['TaskController', 'index'],
        'create' => ['TaskController', 'create'],
        'edit'   => ['TaskController', 'edit'],
        'status' => ['TaskController', 'status'],
        'delete' => ['TaskController', 'delete'],
        'assign' => ['TaskController', 'assign'],
        'unassign' => ['TaskController', 'unassign'],
    ],
    'register'  => ['index' => ['AuthController', 'register']],
    'login'     => ['index' => ['AuthController', 'login']],
    'logout'    => ['index' => ['AuthController', 'logout']],
    'profile'   => ['index' => ['AuthController', 'profile']],
    'dashboard' => ['index' => ['DashboardController', 'index']],
];
