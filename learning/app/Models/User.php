<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Ajout du rôle
        'total_points', // Points gagnés
        'badges_count', // Nombre de badges obtenus
        'last_login_at', // Dernière connexion
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'total_points' => 'integer',
            'badges_count' => 'integer',
        ];
    }

    /**
     * Vérification des rôles
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isEditeur(): bool
    {
        return $this->role === 'editeur';
    }

    public function isModerateur(): bool
    {
        return $this->role === 'moderateur';
    }

    public function isApprenant(): bool
    {
        return $this->role === 'apprenant';
    }

    /**
     * Relations
     */

    // Progression sur les cours
    public function progressions()
    {
        return $this->hasMany(Progression::class);
    }

    // Réponses aux quiz
    public function reponsesQuiz()
    {
        return $this->hasMany(ReponseQuiz::class);
    }

    // Badges débloqués
    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
                    ->withPivot('obtained_at')
                    ->withTimestamps();
    }

    // Questions posées sur le forum
    public function questions()
    {
        return $this->hasMany(ForumQuestion::class);
    }

    // Réponses sur le forum
    public function reponses()
    {
        return $this->hasMany(ForumReponse::class);
    }

    // Activités de l'utilisateur
    public function activites()
    {
        return $this->hasMany(Activite::class);
    }

    /**
     * Méthodes utilitaires
     */

    // Ajouter des points
    public function addPoints(int $points)
    {
        $this->increment('total_points', $points);
        
        // Vérifier si de nouveaux badges sont débloqués
        $this->checkBadges();
    }

    // Vérifier et débloquer les badges
    public function checkBadges()
    {
        $badges = Badge::all();
        $unlockedBadges = [];

        foreach ($badges as $badge) {
            // Vérifier si le badge n'est pas déjà débloqué
            if (!$this->badges->contains($badge)) {
                if ($this->total_points >= $badge->points_required) {
                    $this->badges()->attach($badge, ['obtained_at' => now()]);
                    $this->increment('badges_count');
                    $unlockedBadges[] = $badge;
                }
            }
        }

        return $unlockedBadges;
    }

    // Marquer la dernière connexion
    public function updateLastLogin()
    {
        $this->update(['last_login_at' => now()]);
    }

    // Récupérer les cours terminés
    public function completedCourses()
    {
        return $this->progressions()
                    ->where('completed', true)
                    ->with('course')
                    ->get()
                    ->pluck('course');
    }

    // Récupérer les cours en cours
    public function ongoingCourses()
    {
        return $this->progressions()
                    ->where('completed', false)
                    ->where('started', true)
                    ->with('course')
                    ->get()
                    ->pluck('course');
    }
}