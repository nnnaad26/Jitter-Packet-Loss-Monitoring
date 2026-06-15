# 📡 Jitter & Packet Loss Monitoring

A network Quality of Service (QoS) monitoring system designed to measure and analyze **Jitter** and **Packet Loss** on a TP-Link AC1750 router using **Raspberry Pi 4**. The system automates network performance measurements, stores collected data, and provides real-time monitoring capabilities for network administrators.

## Overview

Network performance plays a critical role in supporting modern applications such as video conferencing, online gaming, cloud services, and IoT systems. Two important Quality of Service (QoS) parameters that directly affect user experience are:

- **Jitter** – variation in packet arrival times.
- **Packet Loss** – percentage of packets lost during transmission.

This project utilizes a Raspberry Pi 4 as a lightweight network monitoring agent to measure these parameters on a TP-Link AC1750 router environment. Data is collected automatically using iPerf3, transmitted through MQTT, stored in MariaDB, and visualized through a web-based monitoring system.

## Objectives

- Measure network jitter in real-time.
- Measure packet loss percentage during data transmission.
- Evaluate network quality based on QoS standards.
- Provide centralized monitoring and historical data storage.
- Support network optimization and troubleshooting.

## Features

- 📊 Real-time Jitter Monitoring
- 📉 Packet Loss Detection
- 🖥️ Raspberry Pi-based Measurement Agent
- 📡 MQTT Data Transmission
- 🗄️ MariaDB Data Storage
- 🌐 Web-based Monitoring Dashboard
- 🔄 Automated Data Collection
- 📈 Historical Performance Analysis
- ⚡ Lightweight and Low-Power Deployment

## System Architecture

```text
                 ┌──────────────────┐
                 │ TP-Link AC1750   │
                 │      Router      │
                 └─────────┬────────┘
                           │
                    Network Traffic
                           │
                           ▼
                 ┌──────────────────┐
                 │ Raspberry Pi 4   │
                 │ QoS Agent        │
                 └─────────┬────────┘
                           │
                    iPerf3 Testing
                           │
                           ▼
                 ┌──────────────────┐
                 │ Python Script    │
                 │ Data Processing  │
                 └─────────┬────────┘
                           │
                     MQTT Protocol
                           │
                           ▼
                 ┌──────────────────┐
                 │ MQTT Broker      │
                 └─────────┬────────┘
                           │
                           ▼
                 ┌──────────────────┐
                 │ MariaDB Database │
                 └─────────┬────────┘
                           │
                           ▼
                 ┌──────────────────┐
                 │ Monitoring Web   │
                 │ Dashboard         │
                 └──────────────────┘
```

## Workflow

1. Raspberry Pi 4 performs network tests using iPerf3.
2. Jitter and packet loss values are extracted automatically.
3. Measurement results are processed using Python scripts.
4. Data is sent to the server via MQTT protocol.
5. Results are stored in MariaDB.
6. Users access monitoring information through a web dashboard.

## QoS Parameters

### Jitter

Jitter represents the variation in packet delivery time.

| Category | Jitter Value |
|-----------|-------------|
| Excellent | 0 ms |
| Good | 0 – 75 ms |
| Fair | 75 – 125 ms |
| Poor | > 125 ms |

### Packet Loss

Packet Loss represents the percentage of lost packets during transmission.

| Category | Packet Loss |
|-----------|-------------|
| Excellent | 0% |
| Good | 0 – 1% |
| Fair | 1 – 5% |
| Poor | > 5% |

## Hardware Requirements

### Raspberry Pi 4

| Component | Specification |
|------------|--------------|
| CPU | Quad-Core Cortex-A72 1.5 GHz |
| RAM | 4 GB LPDDR4 |
| Network | Gigabit Ethernet |
| OS | Raspberry Pi OS (Raspbian) |

### Router

**TP-Link AC1750 (Archer C7)**

Features:
- Dual-Band Wi-Fi (2.4 GHz & 5 GHz)
- Gigabit Ethernet Ports
- QoS Support
- WPA/WPA2 Security
- VPN Support

## Software Stack

### Measurement Tools
- iPerf3

### Programming Language
- Python

### Database
- MariaDB

### Communication Protocol
- MQTT

### Operating System
- Raspberry Pi OS

### Monitoring Platform
- Web Dashboard

## 👩‍💻 Author

**Putri Nadhiyah Salsabila**  
Computer Engineering Student  
Politeknik Negeri Sriwijaya

## 🏫 Research Location

Internet of Things and Cloud Computing Laboratory  
National Formosa University (NFU), Taiwan

## 📄 License

This project is intended for educational, research, and academic purposes.
