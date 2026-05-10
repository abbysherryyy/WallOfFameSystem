# Routes

| Method | URI | Name | Action |
|--------|-----|------|--------|
| GET,HEAD | sanctum/csrf-cookie | sanctum.csrf-cookie | Laravel\Sanctum\Http\Controllers\CsrfCookieController@show |
| GET,HEAD | _ignition/health-check | ignition.healthCheck | Spatie\LaravelIgnition\Http\Controllers\HealthCheckController |
| POST | _ignition/execute-solution | ignition.executeSolution | Spatie\LaravelIgnition\Http\Controllers\ExecuteSolutionController |
| POST | _ignition/update-config | ignition.updateConfig | Spatie\LaravelIgnition\Http\Controllers\UpdateConfigController |
| GET,HEAD | api/user | - | Closure |
| GET,HEAD | / | - | Closure |
| GET,HEAD | login | login | App\Http\Controllers\Auth\LoginController@showLoginForm |
| POST | login | - | App\Http\Controllers\Auth\LoginController@login |
| GET,HEAD | signup | signup | App\Http\Controllers\Auth\SignupController@showForm |
| POST | signup | - | App\Http\Controllers\Auth\SignupController@signup |
| POST | logout | logout | App\Http\Controllers\Auth\LoginController@logout |
| GET,HEAD | admin/dashboard | - | App\Http\Controllers\AdminController@dashboard |
| GET,HEAD | admin/achievements | - | App\Http\Controllers\AdminController@achievements |
| GET,HEAD | admin/achievements/{id}/edit | - | App\Http\Controllers\AdminController@edit |
| PUT | admin/achievements/{id} | - | App\Http\Controllers\AdminController@update |
| GET,HEAD | admin/upcoming | - | App\Http\Controllers\AdminController@showUpcoming |
| GET,HEAD | upcoming | upcoming | App\Http\Controllers\UserController@publicCompetitions |
| GET,HEAD | competitions | - | App\Http\Controllers\Admin\CompetitionController@index |
| POST | competitions | - | App\Http\Controllers\Admin\CompetitionController@store |
| DELETE | competitions/{id} | - | App\Http\Controllers\AdminController@deleteCompetition |
| GET,HEAD | achievements | achievements | App\Http\Controllers\UserController@publicAchievements |
| GET,HEAD | achievements/search | achievements.search | App\Http\Controllers\UserController@searchAchievements |
| GET,HEAD | user/dashboard | user.dashboard | App\Http\Controllers\UserController@dashboard |
| GET,HEAD | submit | - | App\Http\Controllers\UserController@showSubmitForm |
| POST | submit | submit.achievement | App\Http\Controllers\UserController@submitAchievement |
| DELETE | admin/achievements/{id} | - | App\Http\Controllers\AdminController@destroy |
| POST | admin/achievements/{id}/approve | - | App\Http\Controllers\Admin\AchievementController@approve |
| POST | admin/achievements/{id}/reject | - | App\Http\Controllers\Admin\AchievementController@reject |
| GET,HEAD | admin/competitions | - | App\Http\Controllers\Admin\CompetitionController@index |
| POST | admin/competitions | - | App\Http\Controllers\Admin\CompetitionController@store |
| DELETE | admin/competitions/{id} | - | App\Http\Controllers\Admin\CompetitionController@destroy |
