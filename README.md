# 회사 공식 웹사이트 (Company Official Website)

이 프로젝트는 주식회사 대영아이비에스 공식 홈페이지의 소스코드 리포지토리입니다. 워드프레스 (WordPress)를 기반으로 구축되었으며, 유지보수 효율성을 위해 Astra 테마와 차일드 테마 구조를 사용합니다.

## 🛠 기술 스택 (Tech Stack)

- **CMS:** WordPress
- **Parent Theme:** [Astra](https://wpastra.com/)
- **Child Theme:** Astra Child (모든 커스텀 작업 영역)
- **Language:** PHP, CSS, JavaScript

## 📁 프로젝트 구조 (Key Structure)

모든 커스터마이징 작업은 부모 테마를 건드리지 않고 차일드 테마 내부에서만 수행합니다.

- `wp-content/themes/astra-child/`: 핵심 개발 및 수정 영역
    - `functions.php`: 커스텀 기능 및 훅 (Hook) 정의
    - `style.css`: 사이트 전역 및 전용 디자인 스타일
    - `template-parts/404/`: 커스텀 404 페이지 템플릿
- `.gitignore`: 코어 설정 파일 (`wp-config.php`), 로그, 캐시 등 불필요한 파일 추적 제외

## 🚀 개발 및 수정 가이드

1. **커스텀 디자인:** 404 페이지 등 특정 레이아웃 수정이 필요할 경우 `astra-child` 내의 해당 템플릿 파일을 수정합니다.
2. **스타일 수정:** 전역 스타일은 `astra-child/style.css`에 작성하며, 특정 페이지에 국한된 스타일은 가급적 해당 페이지의 Body 클래스 (예: `.error404`)를 선택자로
   사용합니다.
3. **버전 관리:** Git을 사용하여 변경 사항을 추적하며, 서버 환경 파일이나 개인 설정 파일이 포함되지 않도록 주의합니다.

## 🚢 배포 및 동기화

- **작업 도구:** PhpStorm의 Deployment 기능을 활용하여 서버와 실시간 또는 수동 동기화를 수행합니다.
- **적용:** 테마 관련 수정 사항 업로드 후 워드프레스 관리자 (wp-admin)에서 `Astra Child` 테마가 정상적으로 활성화되어 있는지 확인합니다.

## ⚠️ 주의사항

- **코어 수정 금지:** `wp-admin`, `wp-includes` 및 부모 테마 (`astra`) 파일은 업데이트 시 초기화되므로 절대 직접 수정하지 마십시오.
- **보안:** DB 접속 정보나 비밀번호가 포함된 `wp-config.php`는 절대 리포지토리에 커밋하지 않습니다.
