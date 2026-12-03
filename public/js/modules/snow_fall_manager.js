defineModule("SnowFallManager", [], function (
    global,
    requireModule,
    requireDynamic,
    requireLazy,
    module,
    exports
) {
    'use strict';

    if (typeof global.POS_SNOWFALL_ENABLED === 'undefined') {
        global.POS_SNOWFALL_ENABLED = true;
    }

    var animationFrameId = null;
    var canvasElement = null;
    var canvasContext = null;
    var targetContainer = null;
    var snowflakes = [];
    var resizeObserver = null;
    var activeConfig = {
        flakeCount: 45,
        minRadius: 1.5,
        maxRadius: 4,
        minSpeedY: 0.7,
        maxSpeedY: 2.0,
        maxDriftX: 0.8
    };

    function isEnabled() {
        return Boolean(global.POS_SNOWFALL_ENABLED);
    }

    function createFlake(width, height, randomY) {
        return {
            x: Math.random() * width,
            y: randomY ? Math.random() * height : -10,
            radius: activeConfig.minRadius + Math.random() * (activeConfig.maxRadius - activeConfig.minRadius),
            speedY: activeConfig.minSpeedY + Math.random() * (activeConfig.maxSpeedY - activeConfig.minSpeedY),
            driftPhase: Math.random() * Math.PI * 2,
            driftSpeed: 0.01 + Math.random() * 0.02,
            driftAmplitude: Math.random() * activeConfig.maxDriftX,
            opacity: 0.45 + Math.random() * 0.55
        };
    }

    function resizeCanvas() {
        if (!canvasElement || !targetContainer) return;

        var rect = targetContainer.getBoundingClientRect();
        var width = Math.max(1, Math.floor(rect.width || targetContainer.clientWidth || 300));
        var height = Math.max(1, Math.floor(rect.height || targetContainer.clientHeight || 200));

        canvasElement.width = width;
        canvasElement.height = height;

        if (snowflakes.length === 0) {
            snowflakes = [];
            for (var i = 0; i < activeConfig.flakeCount; i++) {
                snowflakes.push(createFlake(width, height, true));
            }
        }
    }

    function stepFrame() {
        if (!isEnabled() || !canvasElement || !canvasContext) {
            stop();
            return;
        }

        var width = canvasElement.width;
        var height = canvasElement.height;

        canvasContext.clearRect(0, 0, width, height);

        for (var i = 0; i < snowflakes.length; i++) {
            var flake = snowflakes[i];
            flake.y += flake.speedY;
            flake.driftPhase += flake.driftSpeed;
            flake.x += Math.cos(flake.driftPhase) * flake.driftAmplitude;

            if (flake.y - flake.radius > height) {
                snowflakes[i] = createFlake(width, height, false);
                continue;
            }

            if (flake.x > width + flake.radius) {
                flake.x = -flake.radius;
            } else if (flake.x < -flake.radius) {
                flake.x = width + flake.radius;
            }

            canvasContext.beginPath();
            canvasContext.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2);
            canvasContext.fillStyle = 'rgba(255, 255, 255, ' + flake.opacity.toFixed(2) + ')';
            canvasContext.fill();
        }

        animationFrameId = global.requestAnimationFrame(stepFrame);
    }

    function mount(containerId, options) {
        if (options && typeof options === 'object') {
            if (typeof options.flakeCount === 'number') activeConfig.flakeCount = options.flakeCount;
            if (typeof options.minRadius === 'number') activeConfig.minRadius = options.minRadius;
            if (typeof options.maxRadius === 'number') activeConfig.maxRadius = options.maxRadius;
            if (typeof options.minSpeedY === 'number') activeConfig.minSpeedY = options.minSpeedY;
            if (typeof options.maxSpeedY === 'number') activeConfig.maxSpeedY = options.maxSpeedY;
            if (typeof options.maxDriftX === 'number') activeConfig.maxDriftX = options.maxDriftX;
        }

        var container = typeof containerId === 'string'
            ? document.getElementById(containerId)
            : containerId;

        if (!container) {
            return false;
        }

        if (targetContainer !== container) {
            stop();
            targetContainer = container;
        }

        var computedStyle = global.getComputedStyle(targetContainer);
        if (computedStyle.position === 'static') {
            targetContainer.style.position = 'relative';
        }

        if (!canvasElement) {
            canvasElement = document.createElement('canvas');
            canvasElement.setAttribute('data-snowfall-canvas', 'true');
            canvasElement.style.position = 'absolute';
            canvasElement.style.inset = '0';
            canvasElement.style.width = '100%';
            canvasElement.style.height = '100%';
            canvasElement.style.pointerEvents = 'none';
            canvasElement.style.zIndex = '5';
            targetContainer.appendChild(canvasElement);
            canvasContext = canvasElement.getContext('2d');
        }

        resizeCanvas();

        if (typeof global.ResizeObserver === 'function' && !resizeObserver) {
            resizeObserver = new global.ResizeObserver(function () {
                resizeCanvas();
            });
            resizeObserver.observe(targetContainer);
        }

        if (isEnabled()) {
            start();
        } else {
            stop();
        }

        return true;
    }

    function start() {
        global.POS_SNOWFALL_ENABLED = true;
        if (!targetContainer || !canvasElement) return;

        resizeCanvas();
        if (canvasElement) {
            canvasElement.style.display = 'block';
        }

        if (!animationFrameId) {
            animationFrameId = global.requestAnimationFrame(stepFrame);
        }
    }

    function stop() {
        global.POS_SNOWFALL_ENABLED = false;
        if (animationFrameId) {
            global.cancelAnimationFrame(animationFrameId);
            animationFrameId = null;
        }
        if (canvasContext && canvasElement) {
            canvasContext.clearRect(0, 0, canvasElement.width, canvasElement.height);
            canvasElement.style.display = 'none';
        }
    }

    function setEnabled(enabled) {
        global.POS_SNOWFALL_ENABLED = Boolean(enabled);
        if (global.POS_SNOWFALL_ENABLED) {
            start();
        } else {
            stop();
        }
    }

    function toggle() {
        setEnabled(!isEnabled());
        return isEnabled();
    }

    function destroy() {
        stop();
        if (resizeObserver) {
            resizeObserver.disconnect();
            resizeObserver = null;
        }
        if (canvasElement && canvasElement.parentNode) {
            canvasElement.parentNode.removeChild(canvasElement);
        }
        canvasElement = null;
        canvasContext = null;
        targetContainer = null;
        snowflakes = [];
    }

    exports.mount = mount;
    exports.start = start;
    exports.stop = stop;
    exports.setEnabled = setEnabled;
    exports.toggle = toggle;
    exports.isEnabled = isEnabled;
    exports.destroy = destroy;

    module.exports = exports;
}, null);