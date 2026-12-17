(function () {
    const canvas = document.getElementById("cay-thong-noel");
    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const context = canvas.getContext("2d");
    if (!context) {
        return;
    }

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const tiers = [
        { top: 4.05, bottom: 3.2, topRadius: 0.03, bottomRadius: 0.55 },
        { top: 3.48, bottom: 2.45, topRadius: 0.04, bottomRadius: 0.82 },
        { top: 2.78, bottom: 1.55, topRadius: 0.05, bottomRadius: 1.08 },
        { top: 1.92, bottom: 0.52, topRadius: 0.06, bottomRadius: 1.32 }
    ];
    const bulbs = [];
    const bulbColors = ["#f6cf62", "#e55359", "#8ce0bb", "#ef9f51"];
    let width = 0;
    let height = 0;
    let frameId = 0;
    let elapsed = 0;

    for (let i = 0; i < 44; i += 1) {
        const tierIndex = i % tiers.length;
        const tier = tiers[tierIndex];
        const position = ((i * 7) % 17) / 17;
        const y = tier.top + (tier.bottom - tier.top) * position;
        const fraction = (y - tier.top) / (tier.bottom - tier.top);
        const radius = tier.topRadius + (tier.bottomRadius - tier.topRadius) * fraction + 0.035;

        bulbs.push({
            x: Math.cos(i * 2.399 + tierIndex) * radius,
            y: y,
            z: Math.sin(i * 2.399 + tierIndex) * radius,
            color: bulbColors[i % bulbColors.length],
            phase: i * 1.73
        });
    }

    function resizeCanvas() {
        const bounds = canvas.getBoundingClientRect();
        const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
        width = bounds.width;
        height = bounds.height;
        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
        draw(elapsed);
    }

    function project(point, angle, scale, centerX, groundY) {
        const cosine = Math.cos(angle);
        const sine = Math.sin(angle);
        const rotatedX = point.x * cosine + point.z * sine;
        const depth = point.z * cosine - point.x * sine;
        const perspective = 5.5 / (5.5 - depth);

        return {
            x: centerX + rotatedX * scale * perspective,
            y: groundY - point.y * scale * perspective,
            depth: depth
        };
    }

    function addFace(faces, points, color, stroke) {
        const depth = points.reduce(function (total, point) {
            return total + point.z;
        }, 0) / points.length;

        faces.push({ points: points, color: color, stroke: stroke, depth: depth });
    }

    function draw(timestamp) {
        if (!width || !height) {
            return;
        }

        context.clearRect(0, 0, width, height);
        const scale = Math.min(height / 4.9, width / 3.35);
        const centerX = width * 0.5;
        const groundY = height * 0.89;
        const angle = reducedMotion ? -0.25 : timestamp * 0.00022;
        const faces = [];

        context.save();
        context.fillStyle = "rgba(0, 0, 0, .28)";
        context.beginPath();
        context.ellipse(centerX, groundY + 2, scale * 1.18, scale * 0.13, 0, 0, Math.PI * 2);
        context.fill();
        context.restore();

        const trunkCorners = [
            { x: -0.17, y: 0.08, z: -0.17 },
            { x: 0.17, y: 0.08, z: -0.17 },
            { x: 0.17, y: 0.08, z: 0.17 },
            { x: -0.17, y: 0.08, z: 0.17 },
            { x: -0.17, y: 0.62, z: -0.17 },
            { x: 0.17, y: 0.62, z: -0.17 },
            { x: 0.17, y: 0.62, z: 0.17 },
            { x: -0.17, y: 0.62, z: 0.17 }
        ];
        const trunkSides = [
            [0, 1, 5, 4], [1, 2, 6, 5], [2, 3, 7, 6], [3, 0, 4, 7]
        ];

        trunkSides.forEach(function (side, index) {
            addFace(
                faces,
                side.map(function (corner) {
                    return trunkCorners[corner];
                }),
                ["#684327", "#805632", "#5a3924", "#936138"][index],
                "rgba(255, 215, 150, .12)"
            );
        });

        tiers.forEach(function (tier, tierIndex) {
            const segments = 22;
            for (let i = 0; i < segments; i += 1) {
                const start = (i / segments) * Math.PI * 2;
                const end = ((i + 1) / segments) * Math.PI * 2;
                const topStart = {
                    x: Math.cos(start) * tier.topRadius,
                    y: tier.top,
                    z: Math.sin(start) * tier.topRadius
                };
                const topEnd = {
                    x: Math.cos(end) * tier.topRadius,
                    y: tier.top,
                    z: Math.sin(end) * tier.topRadius
                };
                const bottomStart = {
                    x: Math.cos(start) * tier.bottomRadius,
                    y: tier.bottom,
                    z: Math.sin(start) * tier.bottomRadius
                };
                const bottomEnd = {
                    x: Math.cos(end) * tier.bottomRadius,
                    y: tier.bottom,
                    z: Math.sin(end) * tier.bottomRadius
                };
                const brightness = 17 + (0.5 + 0.5 * Math.sin(start + 1.1)) * 12 + tierIndex;

                addFace(
                    faces,
                    [topStart, topEnd, bottomEnd, bottomStart],
                    "hsl(148, 48%, " + brightness + "%)",
                    "rgba(137, 212, 158, .16)"
                );
            }
        });

        bulbs.forEach(function (bulb) {
            const point = project(bulb, angle, scale, centerX, groundY);
            faces.push({ bulb: bulb, point: point, depth: point.depth });
        });

        faces.forEach(function (face) {
            if (!face.bulb) {
                face.depth = face.points.reduce(function (total, point) {
                    return total + project(point, angle, scale, centerX, groundY).depth;
                }, 0) / face.points.length;
            }
        });

        faces.sort(function (a, b) {
            return a.depth - b.depth;
        });

        faces.forEach(function (face) {
            if (face.bulb) {
                const pulse = reducedMotion ? 0.9 : 0.62 + (Math.sin(timestamp * 0.004 + face.bulb.phase) + 1) * 0.19;
                const radius = Math.max(2.2, scale * 0.052);
                const glow = context.createRadialGradient(
                    face.point.x - radius * 0.3,
                    face.point.y - radius * 0.3,
                    0,
                    face.point.x,
                    face.point.y,
                    radius * 2.4
                );
                glow.addColorStop(0, "#fff8d8");
                glow.addColorStop(0.23, face.bulb.color);
                glow.addColorStop(1, "rgba(255, 211, 105, 0)");
                context.globalAlpha = pulse;
                context.fillStyle = glow;
                context.beginPath();
                context.arc(face.point.x, face.point.y, radius * 2.4, 0, Math.PI * 2);
                context.fill();
                context.globalAlpha = 1;
                return;
            }

            const projected = face.points.map(function (point) {
                return project(point, angle, scale, centerX, groundY);
            });
            context.beginPath();
            context.moveTo(projected[0].x, projected[0].y);
            projected.slice(1).forEach(function (point) {
                context.lineTo(point.x, point.y);
            });
            context.closePath();
            context.fillStyle = face.color;
            context.fill();
            context.strokeStyle = face.stroke;
            context.lineWidth = 0.7;
            context.stroke();
        });

        const star = project({ x: 0, y: 4.18, z: 0 }, angle, scale, centerX, groundY);
        const starRotation = reducedMotion ? 0 : timestamp * 0.0006;
        const starRadius = Math.max(9, scale * 0.17);
        context.save();
        context.translate(star.x, star.y);
        context.rotate(starRotation);
        context.shadowColor = "#ffd76a";
        context.shadowBlur = 22;
        context.fillStyle = "#ffdc78";
        context.beginPath();
        for (let i = 0; i < 10; i += 1) {
            const radius = i % 2 === 0 ? starRadius : starRadius * 0.43;
            const pointAngle = (i * Math.PI) / 5 - Math.PI / 2;
            const x = Math.cos(pointAngle) * radius;
            const y = Math.sin(pointAngle) * radius;
            if (i === 0) {
                context.moveTo(x, y);
            } else {
                context.lineTo(x, y);
            }
        }
        context.closePath();
        context.fill();
        context.restore();
    }

    function animate(timestamp) {
        elapsed = timestamp;
        draw(timestamp);
        if (!reducedMotion && !document.hidden) {
            frameId = window.requestAnimationFrame(animate);
        }
    }

    window.addEventListener("resize", resizeCanvas);
    document.addEventListener("visibilitychange", function () {
        if (document.hidden && frameId) {
            window.cancelAnimationFrame(frameId);
            frameId = 0;
        } else if (!document.hidden && !reducedMotion && !frameId) {
            frameId = window.requestAnimationFrame(animate);
        }
    });

    resizeCanvas();
    if (!reducedMotion) {
        frameId = window.requestAnimationFrame(animate);
    }
})();