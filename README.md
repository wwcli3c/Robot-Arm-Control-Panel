# Robot Arm Control Panel

A web interface for positioning a six-motor robotic arm. Operators set each joint with a slider, save positions to a database, and load or queue them later.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

![Control panel with six motor sliders and a table of saved poses](interface.png)

## How it works

```mermaid
flowchart LR
    U[Browser panel] -->|fetch, JSON| P[PHP endpoints]
    P --> D[("MySQL<br/>poses")]
    C["Arm controller<br/>(not included)"] -.->|next pose| P
```

Each saved pose has a `status`. New poses start at `1`, meaning waiting to run. The panel requests the oldest waiting pose, applies it to the sliders and sets its status to `0`. A microcontroller could poll the same endpoint, which is how the panel would connect to a physical arm.

| Endpoint | Purpose |
|---|---|
| `save_pose.php` | Save six motor angles |
| `get_all_poses.php` | List saved poses |
| `get_run_pose.php` | Return the oldest pose waiting to run |
| `update_status.php?id=` | Mark a pose as done |
| `remove_pose.php?id=` | Delete a pose |

## Getting started

You need PHP with MySQLi and a MySQL server; XAMPP provides both.

1. Copy this folder into your web root, such as `htdocs/robot-arm`.
2. Create the database:

```sql
CREATE DATABASE robot_arm;
USE robot_arm;

CREATE TABLE poses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    motor1 INT NOT NULL,
    motor2 INT NOT NULL,
    motor3 INT NOT NULL,
    motor4 INT NOT NULL,
    motor5 INT NOT NULL,
    motor6 INT NOT NULL,
    status TINYINT DEFAULT 1
);
```

3. Copy `config.example.php` to `config.php` and enter your database settings.
4. Open `http://localhost/robot-arm/`.

## Limitations

- This is the control interface only. Firmware for the arm is not part of this repository
- There is no sign-in, so run it on a trusted local network

## Next steps

- Add ESP32 or Arduino firmware that polls for the next pose
- Check joint limits on the server
- Use POST for actions that change data, and add authentication
