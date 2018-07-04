<?php
    namespace Czone\Core\Tasks;

    use Czone\Core\Api\NotificationListener;
    use Czone\Core\Authorization\Classes\Permissions;
    use Czone\Core\Tasks\Models\Task;
    use Czone\Core\Tasks\Policies\TaskPolicy;
    use Illuminate\Support\ServiceProvider;

    class TaskServiceProvider extends ServiceProvider
    {
        public function boot()
        {
            $this->loadRoutesFrom(__DIR__.'/routes.php');
            $this->loadMigrationsFrom(__DIR__.'/migrations');
	        $this->loadViewsFrom(__DIR__.'/views', 'tasks');

	        \Gate::policy(Task::class, TaskPolicy::class);
	        Permissions::register('tasks', TasksConstants::getPermissions());
        }

        public function register()
        {

        }
    }
