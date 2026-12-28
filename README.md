<p align="center"><img src="assets/banner.svg" width="100%" alt="Robot Arm Control Panel. Set six motors from the browser, save the pose, and queue it for the arm."></p>

A web interface for positioning a six-motor robotic arm. Operators set each joint with a slider, save positions to a database, and load or queue them later.

<p align="center">
  <a href="#demo"><img src="assets/nav/demo.svg" width="32%" alt="Demo: Save, load and run a pose"></a>
  <a href="#how-it-works"><img src="assets/nav/how-it-works.svg" width="32%" alt="How it works: Panel, endpoints, database"></a>
  <a href="#getting-started"><img src="assets/nav/run-it.svg" width="32%" alt="Run it: PHP and MySQL"></a>
</p>

<p align="center"><img src="https://img.shields.io/badge/PHP-777BB4?logo=php&amp;logoColor=white&amp;style=for-the-badge" alt="PHP"> <img src="https://img.shields.io/badge/MySQL-4479A1?logo=mysql&amp;logoColor=white&amp;style=for-the-badge" alt="MySQL"> <img src="https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&amp;logoColor=black&amp;style=for-the-badge" alt="JavaScript"></p>

## Demo

<p align="center"><img src="assets/demo.gif" width="100%" alt="Moving the sliders, saving two poses, loading one and running it"></p>

<sub>Recorded from the panel running on PHP with a local database.</sub>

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
| `api/save_pose.php` | Save six motor angles |
| `api/list_poses.php` | List saved poses |
| `api/next_pose.php` | Return the oldest pose waiting to run |
| `api/complete_pose.php?id=` | Mark a pose as done |
| `api/delete_pose.php?id=` | Delete a pose |

## Getting started

You need PHP with MySQLi and a MySQL server; XAMPP provides both.

1. Copy this folder into your web root, such as `htdocs/robot-arm`.
2. Create the database by importing [`database/schema.sql`](database/schema.sql) in phpMyAdmin, or from a terminal:

```bash
mysql -u root -p < database/schema.sql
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
