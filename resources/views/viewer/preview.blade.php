<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>3D Preview - Your Custom Design</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css'])
    
    <style>
        body { margin: 0; overflow: hidden; font-family: 'Figtree', sans-serif; }
        #info-panel {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            z-index: 10;
            max-width: 300px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        #controls-hint {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 14px;
            z-index: 10;
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .back-button {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 30px;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.2s;
        }
        .back-button:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .color-swatch {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-left: 8px;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            vertical-align: middle;
        }
        #action-buttons {
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 10;
            display: flex;
            gap: 12px;
        }
        .action-btn {
            background: rgba(59, 130, 246, 0.9);
            backdrop-filter: blur(10px);
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .action-btn:hover {
            background: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body>
    <!-- Info Panel - Using Laravel variables -->
    <div id="info-panel">
        <h2 class="text-xl font-bold text-gray-900 mb-2 capitalize">{{ $type }}</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">Material:</span>
                <span class="font-medium capitalize">{{ $material }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Color:</span>
                <div class="flex items-center">
                    <span>#{{ $color }}</span>
                    <span class="color-swatch" style="background-color: #{{ $color }}"></span>
                </div>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Dimensions:</span>
                <span class="font-medium">{{ $width }} × {{ $height }} × {{ $depth }} cm</span>
            </div>
            @if($notes)
            <div class="flex justify-between">
                <span class="text-gray-600">Notes:</span>
                <span class="font-medium">{{ $notes }}</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Back Button -->
    <a href="{{ route('dashboard') }}" class="back-button flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Dashboard
    </a>

    <!-- Action Buttons -->
    <div id="action-buttons">
        <button class="action-btn" onclick="window.close()">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Close Preview
        </button>
    </div>

    <!-- Controls Hint -->
    <div id="controls-hint">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
        </svg>
        <span>Drag to rotate • Scroll to zoom</span>
    </div>

    <!-- 3D Canvas -->
    <div id="canvas-container"></div>

    <!-- Three.js Script -->
    <script type="importmap">
        {
            "imports": {
                "three": "https://unpkg.com/three@0.128.0/build/three.module.js",
                "three/addons/": "https://unpkg.com/three@0.128.0/examples/jsm/"
            }
        }
    </script>

    <script type="module">
        import * as THREE from 'three';
        import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
        import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
        import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';

        // Use Laravel variables passed from controller
        const furnitureType = '{{ $type }}';
        const materialType = '{{ $material }}';
        const colorHex = '#{{ $color }}';
        const width = parseFloat('{{ $width }}');
        const height = parseFloat('{{ $height }}');
        const depth = parseFloat('{{ $depth }}');

        // Initialize scene
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0x111827);

        // Camera
        const camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 1000);
        camera.position.set(5, 5, 10);

        // Renderer
        const renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        renderer.setPixelRatio(window.devicePixelRatio);
        document.getElementById('canvas-container').appendChild(renderer.domElement);

        // Controls
        const controls = new OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.05;
        controls.autoRotate = true;
        controls.autoRotateSpeed = 1.5;
        controls.enableZoom = true;
        controls.enablePan = true;
        controls.target.set(0, 1, 0);

        // Lighting
        const ambientLight = new THREE.AmbientLight(0x404060);
        scene.add(ambientLight);

        const sunLight = new THREE.DirectionalLight(0xffffff, 1);
        sunLight.position.set(10, 20, 5);
        sunLight.castShadow = true;
        sunLight.receiveShadow = true;
        sunLight.shadow.mapSize.width = 1024;
        sunLight.shadow.mapSize.height = 1024;
        const d = 10;
        sunLight.shadow.camera.left = -d;
        sunLight.shadow.camera.right = d;
        sunLight.shadow.camera.top = d;
        sunLight.shadow.camera.bottom = -d;
        sunLight.shadow.camera.near = 1;
        sunLight.shadow.camera.far = 25;
        scene.add(sunLight);

        const backLight = new THREE.DirectionalLight(0x446688, 0.5);
        backLight.position.set(-5, 0, -10);
        scene.add(backLight);

        // Grid helper
        const gridHelper = new THREE.GridHelper(20, 20, 0x666666, 0x444444);
        gridHelper.position.y = -0.01;
        scene.add(gridHelper);

        // Reflection plane
        const planeGeometry = new THREE.CircleGeometry(8, 32);
        const planeMaterial = new THREE.MeshStandardMaterial({ 
            color: 0x222222, 
            transparent: true, 
            opacity: 0.2,
            side: THREE.DoubleSide
        });
        const plane = new THREE.Mesh(planeGeometry, planeMaterial);
        plane.rotation.x = -Math.PI / 2;
        plane.position.y = 0;
        plane.receiveShadow = true;
        scene.add(plane);

        // Load model
        const loader = new GLTFLoader();
        const dracoLoader = new DRACOLoader();
        dracoLoader.setDecoderPath('https://www.gstatic.com/draco/versioned/decoders/1.4.1/');
        loader.setDRACOLoader(dracoLoader);

        // Model map
        const modelMap = {
            'chair': 'https://threejs.org/examples/models/gltf/Flamingo/glTF/Flamingo.gltf',
            'table': 'https://threejs.org/examples/models/gltf/RobotExpressive/RobotExpressive.glb',
            'sofa': 'https://threejs.org/examples/models/gltf/SheenChair/glTF/SheenChair.gltf',
            'bed': 'https://threejs.org/examples/models/gltf/Flamingo/glTF/Flamingo.gltf',
            'cabinet': 'https://threejs.org/examples/models/gltf/SheenChair/glTF/SheenChair.gltf',
            'desk': 'https://threejs.org/examples/models/gltf/Table/glTF/Table.gltf',
            'bookshelf': 'https://threejs.org/examples/models/gltf/SheenChair/glTF/SheenChair.gltf'
        };

        const modelPath = modelMap[furnitureType] || 'https://threejs.org/examples/models/gltf/Flamingo/glTF/Flamingo.gltf';
        
        // Loading indicator
        const loadingDiv = document.createElement('div');
        loadingDiv.style.position = 'absolute';
        loadingDiv.style.top = '50%';
        loadingDiv.style.left = '50%';
        loadingDiv.style.transform = 'translate(-50%, -50%)';
        loadingDiv.style.color = 'white';
        loadingDiv.style.background = 'rgba(0,0,0,0.7)';
        loadingDiv.style.padding = '16px 24px';
        loadingDiv.style.borderRadius = '8px';
        loadingDiv.style.zIndex = '20';
        loadingDiv.innerHTML = 'Loading 3D model...';
        document.body.appendChild(loadingDiv);

        loader.load(
            modelPath,
            (gltf) => {
                loadingDiv.remove();
                
                const model = gltf.scene;
                
                // Center and scale model
                const box = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const size = box.getSize(new THREE.Vector3());
                
                const maxDim = Math.max(size.x, size.y, size.z);
                const scale = 3 / maxDim;
                
                model.scale.set(scale, scale, scale);
                
                // Center the model
                model.position.x = -center.x * scale;
                model.position.y = -center.y * scale;
                model.position.z = -center.z * scale;
                
                // Apply color
                model.traverse((node) => {
                    if (node.isMesh) {
                        if (node.material) {
                            if (Array.isArray(node.material)) {
                                node.material.forEach(mat => {
                                    if (mat.color) {
                                        mat.color.set(colorHex);
                                    }
                                });
                            } else {
                                if (node.material.color) {
                                    node.material.color.set(colorHex);
                                }
                            }
                        }
                    }
                });
                
                // Apply material properties
                model.traverse((node) => {
                    if (node.isMesh) {
                        if (node.material) {
                            const materials = Array.isArray(node.material) ? node.material : [node.material];
                            materials.forEach(mat => {
                                switch(materialType) {
                                    case 'wood':
                                        mat.roughness = 0.7;
                                        mat.metalness = 0.1;
                                        mat.transparent = false;
                                        break;
                                    case 'metal':
                                        mat.roughness = 0.2;
                                        mat.metalness = 0.9;
                                        mat.transparent = false;
                                        break;
                                    case 'glass':
                                        mat.roughness = 0.1;
                                        mat.metalness = 0.0;
                                        mat.transparent = true;
                                        mat.opacity = 0.6;
                                        break;
                                    case 'plastic':
                                        mat.roughness = 0.4;
                                        mat.metalness = 0.0;
                                        mat.transparent = false;
                                        break;
                                    case 'leather':
                                        mat.roughness = 0.8;
                                        mat.metalness = 0.0;
                                        mat.transparent = false;
                                        break;
                                    default:
                                        mat.roughness = 0.3;
                                        mat.metalness = 0.1;
                                        mat.transparent = false;
                                }
                            });
                        }
                    }
                });
                
                // Apply scale based on dimensions
                const scaleX = width / 80;
                const scaleY = height / 90;
                const scaleZ = depth / 70;
                model.scale.set(scale * scaleX, scale * scaleY, scale * scaleZ);
                
                scene.add(model);
                
                // Adjust camera
                camera.position.set(5, 4, 8);
                controls.target.set(0, 1, 0);
                controls.update();
            },
            (xhr) => {
                const percent = Math.round((xhr.loaded / xhr.total) * 100);
                loadingDiv.innerHTML = `Loading 3D model... ${percent}%`;
            },
            (error) => {
                loadingDiv.remove();
                console.error('Error loading model:', error);
                
                // Fallback cube
                const geometry = new THREE.BoxGeometry(2, 2, 2);
                const material = new THREE.MeshStandardMaterial({ color: colorHex });
                const cube = new THREE.Mesh(geometry, material);
                cube.castShadow = true;
                cube.receiveShadow = true;
                scene.add(cube);
                
                // Show error message
                const errorDiv = document.createElement('div');
                errorDiv.style.position = 'absolute';
                errorDiv.style.top = '20px';
                errorDiv.style.left = '50%';
                errorDiv.style.transform = 'translateX(-50%)';
                errorDiv.style.background = 'rgba(239, 68, 68, 0.9)';
                errorDiv.style.color = 'white';
                errorDiv.style.padding = '12px 24px';
                errorDiv.style.borderRadius = '30px';
                errorDiv.style.zIndex = '30';
                errorDiv.innerHTML = 'Using fallback model - 3D model failed to load';
                document.body.appendChild(errorDiv);
            }
        );

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);
            controls.update();
            renderer.render(scene, camera);
        }
        animate();

        // Window resize
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    </script>
</body>
</html>