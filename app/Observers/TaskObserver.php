<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\Project;

class TaskObserver
{
    // Panggil method update setiap kali task dibuat, diupdate, atau dihapus
    public function created(Task $task): void { $this->updateProjectProgress($task->project); }
    public function updated(Task $task): void { $this->updateProjectProgress($task->project); }
    public function deleted(Task $task): void { $this->updateProjectProgress($task->project); }

    /**
     * Logika utama untuk menghitung progress dan status proyek.
     */
    protected function updateProjectProgress(Project $project)
    {
        $totalTasks = $project->tasks()->count();
        $completedTasks = $project->tasks()->where('is_completed', true)->count();

        // Hindari pembagian dengan nol
        if ($totalTasks > 0) {
            $progress = round(($completedTasks / $totalTasks) * 100);
        } else {
            $progress = 0;
        }

        $project->progress = $progress;

        // Update status secara otomatis
        if ($progress == 100) {
            $project->status = 'Completed';
        } elseif ($progress > 0) {
            $project->status = 'In Progress';
        } else {
            // Kembalikan ke status awal jika semua tugas belum selesai
             if($project->status == 'Completed'){
                $project->status = 'In Progress';
             }
        }

        $project->save();
    }
}