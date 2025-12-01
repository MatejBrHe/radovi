# Radovi

This is a repo for course Advanced web programing for LV5.

Applicatiaon uses a starter kit for authentification and registration. To do anything in the app user needs to login or register if he/she doesn't have an account.

To run the app just run:
```
php artisan serve
```

## Usage
There are 3 roles for the accounts (student, professor and admin).

### Admin
Login info for admin account is:

    username: admin
    email: admin@admin.com
    password: adminadmin

Without admin account you can't change the roles of the new users. New users are created with no role and the role needs to be assigned to them through the admin dashboard.

### Student
Students have a list of tasks to which they can apply. The maximal numbe of taskt to which they can apply is 5, if they try to apply to more than that the system will ignore it.

Students can also see all the tasks they applied to by going on the tab My tasks. Tasks there are sorted by priority.

### Professor
Professors can add tasks on the Add tasks tab. On that tab professors can choose the language of that page with HR and EN options.

On Applicants tab professors can see all the students that applied to their tasks. Profesors can only accept the students that have the priority 1 on a certain task (as is specified in the BONUS task in LV5). When they accept someone all the other students get rejected, but they can be accepted again if the professor changes his mind.
