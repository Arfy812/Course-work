@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<style>
            :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --danger-color: #ea4335;
            --warning-color: #fbbc05;
            --light-color: #f8f9fa;
            --dark-color: #202124;
            --gray-color: #dadce0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hidden {
            display: none !important;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #0d62d9;
        }

        .btn-secondary {
            background-color: var(--secondary-color);
        }

        .btn-secondary:hover {
            background-color: #2d8c47;
        }

        .btn-danger {
            margin-top: 8px;
            background-color: var(--danger-color);
        }

        .btn-danger:hover {
            background-color: #d33426;
        }

        .btn-warning {
            background-color: var(--warning-color);
            color: var(--dark-color);
        }

        .btn-warning:hover {
            background-color: #e2a704;
        }

        .btn-small {
            margin-top: 8px;
            padding: 5px 10px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--gray-color);
            border-radius: 4px;
            font-size: 16px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        h1, h2, h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 0 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1px;
            font-size: 16px;
            font-weight: bold;
            color: #203B49;
        }
        .logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .logo p {
            margin: 0;
            line-height: 1.2;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .burger-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
            width: 30px;
            height: 21px;
            position: relative;
        }

        .burger-menu span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: var(--dark-color);
            border-radius: 3px;
            transition: all 0.3s ease;
            position: absolute;
        }

        .burger-menu span:nth-child(1) {
            top: 0;
        }

        .burger-menu span:nth-child(2) {
            top: 9px;
        }

        .burger-menu span:nth-child(3) {
            top: 18px;
        }

        .burger-menu.active span:nth-child(1) {
            transform: rotate(45deg);
            top: 9px;
        }

        .burger-menu.active span:nth-child(2) {
            opacity: 0;
        }

        .burger-menu.active span:nth-child(3) {
            transform: rotate(-45deg);
            top: 9px;
        }

        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: white;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            z-index: 99;
            padding: 20px;
            flex-direction: column;
            gap: 15px;
        }

        .mobile-menu.active {
            display: flex;
        }

        .mobile-menu a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-color);
            transition: color 0.3s;
        }

        .mobile-menu a:hover {
            color: var(--primary-color);
        }

        .mobile-menu a:last-child {
            border-bottom: none;
        }



        .hero {
            background-image: url(../images/4.png);
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            color: white;
            padding: 0px 20px;
            min-height: 500px;
        }

        .hero .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
        }

        .hero-image {
            flex-shrink: 0;
        }

        .hero-image img {
            width: 500px;
            height: auto;
            max-width: 100%;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 20px;
            margin: 0 0 30px 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
            line-height: 1.6;
        }

        .features {
            padding: 80px 0;
        }

        .step-form {
            max-width: 800px;
            margin: 0 auto;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .emergency-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .emergency-type {
            border: 2px solid var(--gray-color);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .emergency-type:hover {
            border-color: var(--primary-color);
        }

        .emergency-type.selected {
            border-color: var(--primary-color);
            background-color: rgba(26, 115, 232, 0.1);
        }

        .emergency-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .dashboard {
            padding: 30px 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .widget {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .widget h3 {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--gray-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--gray-color);
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-new {
            background-color: #e8f0fe;
            color: var(--primary-color);
        }

        .status-in-progress {
            background-color: #fef7e0;
            color: var(--warning-color);
        }

        .status-completed {
            background-color: #e6f4ea;
            color: var(--secondary-color);
        }

        .status-busy {
            background-color: #fef7e0;
            color: var(--warning-color);
        }

        .status-free {
            background-color: #e6f4ea;
            color: var(--secondary-color);
        }

        .status-critical {
            background-color: #fce8e6;
            color: var(--danger-color);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: var(--danger-color);
        }

.members-container {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
}

.member-tag {
    background-color: #e3f2fd;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.member-tag .remove {
    cursor: pointer;
    color: #666;
    font-weight: bold;
}

.member-tag .remove:hover {
    color: #f44336;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 20px;
}

        .progress-container {
            width: 100%;
            background-color: #f0f0f0;
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
        }

        .progress-bar {
            height: 20px;
            background: linear-gradient(90deg, var(--primary-color));
            border-radius: 10px;
            transition: width 0.5s ease-in-out;
            text-align: center;
            color: white;
            font-weight: bold;
            line-height: 20px;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            position: relative;
        }

        .progress-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #f0f0f0;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 2px solid #ddd;
        }

        .step-circle.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .step-circle.completed {
            background-color: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }

        .step-label {
            font-size: 12px;
            color: #666;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #ddd;
            z-index: 1;
        }

        .map-container {
            width: 100%;
            height: 300px;
            background-color: #e9ecef;
            border-radius: 8px;
            margin: 15px 0;
            border: 2px solid var(--gray-color);
        }

        #application-map, #brigade-map, #address-map {
            width: 100%;
            height: 100%;
            border-radius: 6px;
        }

        .application-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }

        .detail-section {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
        }

        .detail-section h4 {
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .application-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .timeline {
            margin: 20px 0;
            position: relative;
        }

        .timeline-item {
            padding: 10px 0 10px 20px;
            border-left: 2px solid var(--primary-color);
            margin-left: 15px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 15px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--primary-color);
        }

        .timeline-item:last-child {
            border-left: 2px solid transparent;
        }

        .timeline-date {
            font-size: 12px;
            color: #666;
        }

        .timeline-content {
            margin-top: 5px;
        }

        .photo-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin: 15px 0;
        }

        .photo-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
        }

        .photo-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .photo-item:hover img {
            transform: scale(1.05);
        }

        .chat-container {
            border: 1px solid var(--gray-color);
            border-radius: 8px;
            height: 400px;
            display: flex;
            flex-direction: column;
        }

        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background-color: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 70%;
            word-wrap: break-word;
        }

        .message.user {
            background-color: var(--primary-color);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .message.dispatcher {
            background-color: white;
            border: 1px solid var(--gray-color);
            margin-right: auto;
            border-bottom-left-radius: 4px;
        }

        .message-time {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
        }

        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid var(--gray-color);
            background: white;
        }

        .chat-input input {
            flex: 1;
            margin-right: 10px;
        }

        .brigade-form {
            max-width: 600px;
            margin: 0 auto;
        }

        .members-input {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .members-input input {
            flex: 1;
        }

        .members-list {
            margin: 10px 0;
        }

        .member-tag {
            display: inline-block;
            background: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            margin: 5px;
            font-size: 14px;
        }

        .member-tag .remove {
            margin-left: 5px;
            cursor: pointer;
        }

        .priority-high {
            color: var(--danger-color);
            font-weight: bold;
        }

        .priority-medium {
            color: var(--warning-color);
            font-weight: bold;
        }

        .priority-low {
            color: var(--secondary-color);
            font-weight: bold;
        }

        /* Адаптивность */
        @media (max-width: 1024px) {
            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 18px;
            }

            .dashboard-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }

            .application-details {
                grid-template-columns: 1fr;
            }

            .progress-steps {
                flex-wrap: wrap;
                gap: 10px;
            }

            .progress-step {
                flex: 0 0 calc(50% - 10px);
            }

            .progress-steps::before {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .burger-menu {
                display: flex;
            }

            .hero .container {
                flex-direction: column;
                text-align: center;
                gap: 30px;
            }

            .hero-content {
                max-width: 100%;
                text-align: center;
            }
            .hero-image {
                opacity: 0;
                height: 0;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .modal-content {
                width: 95%;
                margin: 5% auto;
                padding: 15px;
            }

            .application-details {
                grid-template-columns: 1fr;
            }

            .progress-steps {
                flex-direction: column;
                gap: 15px;
            }

            .progress-steps::before {
                display: none;
            }

            .message {
                max-width: 85%;
            }

            .emergency-types {
                grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            }

            .emergency-icon {
                font-size: 28px;
            }

            .form-navigation {
                flex-direction: column;
                gap: 10px;
            }

            .form-navigation .btn {
                width: 100%;
            }

            .members-input {
                flex-direction: column;
            }

            .members-input input {
                margin-bottom: 10px;
            }

            .chat-container {
                height: 350px;
            }

            .photo-gallery {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }

            .photo-item img {
                height: 100px;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .step-form {
                padding: 0 10px;
            }

            .card {
                padding: 15px;
            }

            .container {
                padding: 0 15px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 28px;
            }

            .hero p {
                font-size: 14px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 14px;
            }

            .emergency-types {
                grid-template-columns: 1fr 1fr;
            }

            .emergency-icon {
                font-size: 24px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .widget {
                padding: 15px;
            }

            .modal-content {
                width: 98%;
                margin: 2% auto;
                padding: 10px;
            }

            .chat-container {
                height: 300px;
            }

            .photo-gallery {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }

            .photo-item img {
                height: 80px;
            }

            .application-actions {
                flex-direction: column;
            }

            .application-actions .btn {
                width: 100%;
            }

            .map-container {
                height: 250px;
            }

            .progress-step {
                flex: 0 0 100%;
            }

            .step-circle {
                width: 25px;
                height: 25px;
                font-size: 12px;
            }

            .step-label {
                font-size: 10px;
            }
        }

        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        .chat-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
            height: 600px;
        }

        .chat-list-container {
            border-right: 1px solid var(--gray-color);
            padding-right: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chat-list {
            overflow-y: auto;
            flex: 1;
        }

        .chat-window {
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 10px;
            border-bottom: 1px solid var(--gray-color);
        }

        .no-chat-selected {
            text-align: center;
            color: #666;
            margin-top: 50%;
        }

        .chat-list-item:hover {
            background-color: #f5f5f5;
        }

        @media (max-width: 1024px) {
            .chat-layout {
                grid-template-columns: 250px 1fr;
            }
        }

        @media (max-width: 768px) {
            .chat-layout {
                grid-template-columns: 1fr;
                grid-template-rows: 200px 1fr;
                height: 500px;
            }

            .chat-list-container {
                border-right: none;
                border-bottom: 1px solid var(--gray-color);
                padding-right: 0;
                padding-bottom: 20px;
            }

            .chat-list {
                max-height: 150px;
            }
        }

        @media (max-width: 480px) {
            .chat-layout {
                height: 450px;
            }

            .chat-container {
                height: 300px;
            }
            .hero {
                padding: 60px 15px;
                min-height: 400px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero p {
                font-size: 16px;
            }
        }

                 /* ===== Футер ===== */
                 .footer {
    background: #0f172a;
    color: rgba(255,255,255,0.9);
    padding-top: 60px;
  }
  .footer__grid {
    display: grid;

    gap: 40px;
    padding-bottom: 40px;
  }
  @media (min-width: 768px) {
    .footer__grid {
      grid-template-columns: 1.5fr repeat(3, 1fr);
    }
  }
  .footer__col h4 {
    color: white;
    font-size: 1.1rem;
    margin-bottom: 16px;
    position: relative;
    padding-bottom: 8px;
  }
  .footer__col h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background: var(--color-secondary);
    border-radius: 2px;
  }
  .footer__col ul {
    list-style: none;
  }
  .footer__col li {
    margin-bottom: 10px;
  }
  .footer__col a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color var(--transition);
  }
  .footer__col a:hover {
    color: white;
    text-decoration: underline;
  }
  .footer__contacts {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 16px;
  }
  .footer__contacts a {
    color: white;
  }
  .logo--footer img {
    width: 60px !important;
    height: auto !important;
  }
  .logo__icon-wrapper img {
    width: 60px !important;
    height: auto !important;
  }
  .footer__contacts p {

    color: rgba(255,255,255,0.7);
  }

  .footer__bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 20px 0;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.7);
    text-align: center;
  }
  .footer__bottom .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 12px;
  }
  .footer__bottom p {
    margin: 0;
    line-height: 1.5;
    width: 100%;
  }

  .footer__social {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
  }

  .footer__social-label {
    display: block;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.8);
    margin-bottom: 12px;
  }

  .social-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    color: white;
    text-decoration: none;
    transition: all var(--transition);
    position: relative;
    overflow: hidden;
  }

  .social-link::before {
    content: '';
    position: absolute;
    inset: 0;
    background: currentColor;
    opacity: 0;
    transition: opacity var(--transition);
    z-index: 0;
  }

  .social-link:hover::before {
    opacity: 0.15;
  }

  .social-link:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
  }

  .social-link:focus {
    outline: 2px solid var(--color-secondary);
    outline-offset: 2px;
  }

  .social-icon {
    width: 30px;
    height: 30px;
    position: relative;
    z-index: 1;
    transition: transform var(--transition);
  }

  .social-link:hover .social-icon {
    transform: scale(1.1);
  }

  /* 🔹 Цвета для каждой платформы */
  .social-link--vk {
    color: #0077FF;
    background: rgba(0, 119, 255, 0.15);
  }
  .social-link--vk:hover {
    background: #0077FF;
  }

  .social-link--telegram {
    color: #0077FF;
    background: rgba(36, 161, 222, 0.15);
  }
  .social-link--telegram:hover {
    background: #0077FF;
  }
  .logo__text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
  }
  .logo__text strong {
    font-size: 1rem;
    color: var(--color-text);
  }
  .logo__text small {
    font-size: 0.85rem;
    color: var(--color-text-muted);
  }

  .logo--footer .logo__text strong {
    color: white;
  }
  .logo--footer .logo__text small {
    color: rgba(255,255,255,0.8);
  }

   /* ===== Шапка ===== */
   .header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--color-border);
    padding: 5px 0;
  }

  .header__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .header__brand {
    flex-shrink: 0;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
  }
  .nav {
    flex: 1;
    display: flex;
    justify-content: center;
    position: relative;
  }

  .logo__icon {
    font-size: 1.8rem;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .logo__text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
  }
  .logo__text strong {
    font-size: 1.1rem;
    color: var(--color-text);
  }
  .logo__text small {
    font-size: 0.85rem;
    color: var(--color-text-muted);
  }

  .logo--footer .logo__text strong {
    color: white;
  }
  .logo--footer .logo__text small {
    color: rgba(255,255,255,0.8);
  }

  .header__slogan {
    font-size: 0.9rem;
    color: var(--color-text-muted);
    margin: 0;
    display: none;
  }
  @media (min-width: 768px) {
    .header__slogan {
      display: block;
    }
  }

  /* Навигация */
  .nav__toggle {
    display: flex;
    flex-direction: column;
    gap: 5px;
    background: none;
    border: none;
    padding: 8px;
    cursor: pointer;
    z-index: 101;
  }
  .nav__toggle-line {
    display: block;
    width: 24px;
    height: 3px;
    background: var(--color-text);
    border-radius: 2px;
    transition: var(--transition);
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(2) {
    opacity: 0;
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
  }
  .nav__toggle-icon,
  .nav__toggle-icon::before,
  .nav__toggle-icon::after {
    content: '';
    display: block;
    width: 24px;
    height: 3px;
    background: var(--color-text);
    border-radius: 2px;
    transition: var(--transition);
  }
  .nav__toggle-icon::before { transform: translateY(-8px); }
  .nav__toggle-icon::after { transform: translateY(5px); }

  .nav__menu {
    display: none;
    list-style: none;
    gap: 4px;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    padding: 16px 20px;
    border-bottom: 1px solid var(--color-border);
    box-shadow: var(--shadow-md);
    flex-direction: column;
  }
  .nav__menu.active {
    display: flex;
  }
  .nav__link {
    display: block;
    padding: 10px 4px;
    color: var(--color-text);
    text-decoration: none;
    font-weight: 500;
    transition: color var(--transition);
  }
  .nav__link:hover {
    color: var(--color-primary);
  }

  @media (min-width: 900px) {
    .nav__toggle { display: none; }
    .nav__menu {
      display: flex !important;
      position: static !important;
      flex-direction: row !important;
      justify-content: center;
      background: none !important;
      padding: 0 !important;
      box-shadow: none !important;
      border: none !important;
      list-style: none;
      gap: 4px;
      margin: 0;
    }

    .nav__link {
      padding: 8px 12px;
      border-radius: 8px;
      color: var(--color-text);
      text-decoration: none;
      font-weight: 500;
      transition: color var(--transition), background var(--transition);
    }
    .nav__link:hover {
      color: var(--color-primary-dark);
    }
  }
  @media (max-width: 899px) {

    .nav__menu {
      display: none;
      list-style: none;
      gap: 4px;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: white;
      padding: 16px 20px;
      border-bottom: 1px solid var(--color-border);
      box-shadow: var(--shadow-md);
      flex-direction: column;
    }
    .nav__menu.active {
      display: flex;
    }
  .nav__toggle {
    display: flex;
    order: 3;
    flex-shrink: 0; /* Бургер справа от логотипа */
  }

  .nav {
    justify-content: flex-start;
    order: 2;
    width: 100%;
  }

  .nav__menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    padding: 16px 20px;
    border-bottom: 1px solid var(--color-border);
    box-shadow: var(--shadow-md);
    flex-direction: column;
    list-style: none;
    z-index: 99;
  }

    .nav__link {
      padding: 12px 4px;
      color: var(--color-text);
      text-decoration: none;
      font-weight: 500;
    }
  }

  .btn--outline {
    background: #1a73e8;
    border-color: #1a73e8;
    color: white;
}

.btn--outline:hover {
    background: #0d62d9;
    color: white;
}
</style>
<div class="container" style="padding: 40px 0;">
    <h1>Личный кабинет</h1>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Мои заявки</h2>
            <a href="{{ route('applications.create') }}" class="btn btn-primary">Подать заявку</a>
        </div>

        <div id="user-applications">
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 20px;">📝</div>
                <h3>Загрузка заявок...</h3>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для детального просмотра заявки -->
<div id="application-detail-modal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="closeApplicationDetail()">&times;</span>
        <h2>Детали заявки №<span id="detail-application-id"></span></h2>

        <div class="progress-container">
            <div class="progress-bar" id="application-progress-bar" style="width: 0%">0%</div>
        </div>

        <div class="progress-steps">
            <div class="progress-step">
                <div class="step-circle" id="step-1-circle">1</div>
                <div class="step-label">Подана</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-2-circle">2</div>
                <div class="step-label">Назначена</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-3-circle">3</div>
                <div class="step-label">В работе</div>
            </div>
            <div class="progress-step">
                <div class="step-circle" id="step-4-circle">4</div>
                <div class="step-label">Выполнена</div>
            </div>
        </div>

        <div class="application-details">
            <div class="detail-section">
                <h4>Основная информация</h4>
                <p><strong>Тип аварии:</strong> <span id="detail-type"></span></p>
                <p><strong>Приоритет:</strong> <span id="detail-priority"></span></p>
                <p><strong>Статус:</strong> <span id="detail-status"></span></p>
                <p><strong>Дата подачи:</strong> <span id="detail-created"></span></p>
            </div>

            <div class="detail-section">
                <h4>Контактные данные</h4>
                <p><strong>ФИО:</strong> <span id="detail-fio"></span></p>
                <p><strong>Телефон:</strong> <span id="detail-phone"></span></p>
                <p><strong>Email:</strong> <span id="detail-email"></span></p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Адрес и описание</h4>
                <p><strong>Адрес:</strong> <span id="detail-address"></span></p>
                <p><strong>Описание проблемы:</strong></p>
                <p id="detail-description"></p>
            </div>

            <div class="detail-section" style="grid-column: 1 / -1;">
                <h4>Назначенная бригада</h4>
                <p id="detail-brigade">Не назначена</p>
                <p id="detail-brigade-contacts"></p>
            </div>
        </div>

        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Прикрепленные фотографии</h4>
            <div id="detail-photos" class="photo-gallery"></div>
        </div>

        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Местоположение</h4>
            <div class="map-container">
                <div id="application-map"></div>
            </div>
        </div>

        <div class="detail-section" style="grid-column: 1 / -1;">
            <h4>Чат с диспетчером</h4>
            <div class="chat-container" style="height: 300px;">
                <div class="chat-messages" id="application-chat-messages"></div>
                <div class="chat-input">
                    <input type="text" id="application-message-input" placeholder="Введите сообщение..." onkeypress="if(event.keyCode==13) sendApplicationMessage()">
                    <button class="btn" onclick="sendApplicationMessage()">Отправить</button>
                </div>
            </div>
        </div>

        <div class="timeline">
            <h4>История статусов</h4>
            <div id="detail-timeline"></div>
        </div>

        <div class="application-actions">
            <button class="btn btn-danger" onclick="closeApplicationDetail()">❌ Закрыть</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const currentUserId = {{ auth()->id() }};
    const csrfToken = '{{ csrf_token() }}';
</script>
<script src="https://api-maps.yandex.ru/2.1/?apikey={{ env('YANDEX_MAPS_API_KEY', 'test') }}&lang=ru_RU"></script>
<script src="{{ asset('js/maps.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadUserApplications();
    });

    // Функция загрузки заявок пользователя
    async function loadUserApplications() {
        try {
            const response = await fetch('/user/applications');
            const applications = await response.json();

            const container = document.getElementById('user-applications');

            if (applications.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px;">
                        <div style="font-size: 48px; margin-bottom: 20px;">📝</div>
                        <h3>У вас пока нет заявок</h3>
                        <p>Нажмите кнопку "Подать заявку" чтобы создать первую заявку</p>
                        <a href="{{ route('applications.create') }}" class="btn" style="margin-top: 20px;">Подать заявку</a>
                    </div>
                `;
                return;
            }

            let html = `
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Тип</th>
                                <th>Адрес</th>
                                <th>Дата</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            applications.forEach(app => {
                let statusClass = '';
                switch(app.status) {
                    case 'new': statusClass = 'status-new'; break;
                    case 'assigned': statusClass = 'status-in-progress'; break;
                    case 'in_progress': statusClass = 'status-in-progress'; break;
                    case 'completed': statusClass = 'status-completed'; break;
                }

                html += `
                    <tr>
                        <td>${app.id}</td>
                        <td>${app.type}</td>
                        <td>${app.address}</td>
                        <td>${new Date(app.created_at).toLocaleDateString()}</td>
                        <td><span class="status-badge ${statusClass}">${getStatusText(app.status)}</span></td>
                        <td>
                            <button class="btn" onclick="viewApplicationDetails(${app.id})">👁️ Подробнее</button>
                        </td>
                    </tr>
                `;
            });

            html += '</tbody></table></div>';
            container.innerHTML = html;
        } catch (error) {
            console.error('Ошибка загрузки заявок:', error);
        }
    }

    // Функция отправки сообщения из чата в модальном окне
    async function sendApplicationMessage() {
        const input = document.getElementById('application-message-input');
        const message = input.value.trim();

        if (!message) {
            alert('Введите сообщение');
            return;
        }

        const applicationId = parseInt(document.getElementById('detail-application-id').textContent);

        if (!applicationId) {
            alert('Ошибка: не выбрана заявка');
            return;
        }

        try {
            const response = await fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    application_id: applicationId,
                    message: message
                })
            });

            const data = await response.json();

            if (response.ok) {
                input.value = '';
                loadApplicationChat(applicationId);
            } else {
                alert('Ошибка отправки: ' + (data.message || 'Неизвестная ошибка'));
            }
        } catch (error) {
            console.error('Ошибка отправки сообщения:', error);
            alert('Ошибка соединения');
        }
    }

    // Функция загрузки чата для конкретной заявки
    async function loadApplicationChat(applicationId) {
        try {
            const response = await fetch(`/chat/${applicationId}`);
            const messages = await response.json();

            const container = document.getElementById('application-chat-messages');
            container.innerHTML = '';

            if (messages.length === 0) {
                container.innerHTML = '<div style="text-align: center; padding: 20px; color: #666;">Нет сообщений</div>';
                return;
            }

            messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${msg.user_id === currentUserId ? 'user' : 'dispatcher'}`;

                const date = new Date(msg.created_at);
                const formattedDate = date.toLocaleString();

                messageDiv.innerHTML = `
                    <div>${msg.message}</div>
                    <div class="message-time">${formattedDate}</div>
                `;
                container.appendChild(messageDiv);
            });

            container.scrollTop = container.scrollHeight;
        } catch (error) {
            console.error('Ошибка загрузки чата:', error);
        }
    }

    // Функция закрытия модального окна
    function closeApplicationDetail() {
        document.getElementById('application-detail-modal').style.display = 'none';
    }
</script>
@endpush
