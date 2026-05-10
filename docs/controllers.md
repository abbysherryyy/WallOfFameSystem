# Controllers

## AdminController
*Location:* app/Http/Controllers/AdminController.php

### Methods
- dashboard()
- achievements()
- edit()
- update()
- destroy()
- showUpcoming()
- deleteCompetition()

## AchievementController
*Location:* app/Http/Controllers/Admin\AchievementController.php

### Methods
- index()
- approve()
- reject()
- destroy()
- edit()
- update()
- achievements()

## CompetitionController
*Location:* app/Http/Controllers/Admin\CompetitionController.php

### Methods
- index()
- store()
- destroy()
- publicIndex()

## LoginController
*Location:* app/Http/Controllers/Auth\LoginController.php

### Methods
- showLoginForm()
- login()
- logout()

## SignupController
*Location:* app/Http/Controllers/Auth\SignupController.php

### Methods
- showForm()
- signup()

## Controller
*Location:* app/Http/Controllers/Controller.php

### Methods
- authorize()
- authorizeForUser()
- authorizeResource()
- validateWith()
- validate()
- validateWithBag()

## UserController
*Location:* app/Http/Controllers/UserController.php

### Methods
- dashboard()
- publicAchievements()
- searchAchievements()
- publicCompetitions()
- showSubmitForm()
- submitAchievement()

