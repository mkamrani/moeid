<?php

declare(strict_types=1);

# Experiment class for creating, reading, updating and deleting experiments
class Experiment
{
    # Constructor for the Experiment class
    public function __construct(
        private int $id,
        private string $title,
        private int $lightLevel,
        private int $triggerLevel,
        private float $resistance,
        private float $outputVoltage,
        private bool $lampOn,
        private string $notes,
        private string $updatedAt,
    ) {
    }

    # Method to get all experiments
    public static function all(): array
    {
        $rows = Database::pdo()
            ->query('SELECT * FROM experiments ORDER BY updated_at DESC')
            ->fetchAll();

        return array_map([self::class, 'fromRow'], $rows);
    }

    # Method to find an experiment by id
    public static function find(int $id): ?self
    {
        $statement = Database::pdo()->prepare(
            'SELECT * FROM experiments WHERE id = ? LIMIT 1'
        );
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row ? self::fromRow($row) : null;
    }

    # Method to save an experiment
    public static function save(
        ?int $id,
        LightSensor $sensor,
        string $title,
        int $lightLevel,
        int $triggerLevel,
        string $notes,
    ): void {
        $title = trim($title);
        $notes = trim($notes);

        if ($title === '' || strlen($title) > 80) {
            throw new InvalidArgumentException('Enter a title of up to 80 characters.');
        }
        if (strlen($notes) > 500) {
            throw new InvalidArgumentException('Your observation must be 500 characters or fewer.');
        }

        $reading = $sensor->simulate($lightLevel, $triggerLevel);

        if ($id) {
            $statement = Database::pdo()->prepare(
                'UPDATE experiments
                 SET title = ?, light_level = ?, trigger_level = ?, resistance_kohm = ?,
                     output_voltage = ?, lamp_on = ?, notes = ?
                 WHERE id = ?'
            );
            $statement->execute([
                $title,
                $reading['lightLevel'],
                $reading['triggerLevel'],
                $reading['resistance'],
                $reading['outputVoltage'],
                (int) $reading['lampOn'],
                $notes,
                $id,
            ]);
            return;
        }

        $statement = Database::pdo()->prepare(
            'INSERT INTO experiments
                (sensor_id, title, light_level, trigger_level, resistance_kohm,
                 output_voltage, lamp_on, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $sensor->getId(),
            $title,
            $reading['lightLevel'],
            $reading['triggerLevel'],
            $reading['resistance'],
            $reading['outputVoltage'],
            (int) $reading['lampOn'],
            $notes,
        ]);
    }

    # Method to delete an experiment
    public static function delete(int $id): void
    {
        $statement = Database::pdo()->prepare('DELETE FROM experiments WHERE id = ?');
        $statement->execute([$id]);
    }

    # Method to create an experiment from a database row
    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['title'],
            (int) $row['light_level'],
            (int) $row['trigger_level'],
            (float) $row['resistance_kohm'],
            (float) $row['output_voltage'],
            (bool) $row['lamp_on'],
            $row['notes'],
            $row['updated_at'],
        );
    }

    # Getters for the experiment class.  We use getters to encapsulate the data and provide a public interface for accessing it.
    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getLightLevel(): int { return $this->lightLevel; }
    public function getTriggerLevel(): int { return $this->triggerLevel; }
    public function getResistance(): float { return $this->resistance; }
    public function getOutputVoltage(): float { return $this->outputVoltage; }
    public function isLampOn(): bool { return $this->lampOn; }
    public function getNotes(): string { return $this->notes; }
    public function getUpdatedAt(): string { return $this->updatedAt; }
}
