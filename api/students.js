const { Pool } = require("pg");

const pool = new Pool({
    connectionString: process.env.DATABASE_URL,
    ssl: { rejectUnauthorized: false }
});

const fields = [
    "roll_no",
    "full_name",
    "father_name",
    "email",
    "phone",
    "gender",
    "dob",
    "department",
    "semester",
    "city"
];

function respondError(res, status, message) {
    return res.status(status).json({ error: message });
}

module.exports = async function handler(req, res) {
    try {
        if (req.method === "GET") {
            const result = await pool.query("SELECT * FROM students ORDER BY id DESC");
            return res.status(200).json(result.rows);
        }

        if (req.method === "POST") {
            const body = req.body;
            if (!body || typeof body !== "object" || Array.isArray(body)) {
                return respondError(res, 400, "A student object is required.");
            }

            const values = fields.map((field) => body[field] === "" ? null : body[field] ?? null);
            if (values[0] == null || values[1] == null) {
                return respondError(res, 400, "roll_no and full_name are required.");
            }

            if (body.id !== undefined && body.id !== null && body.id !== "") {
                const id = Number(body.id);
                if (!Number.isInteger(id) || id < 1) {
                    return respondError(res, 400, "A valid student id is required.");
                }

                const assignments = fields.map((field, index) => `${field} = $${index + 1}`).join(", ");
                const result = await pool.query(
                    `UPDATE students SET ${assignments} WHERE id = $${fields.length + 1} RETURNING *`,
                    [...values, id]
                );
                if (result.rowCount === 0) {
                    return respondError(res, 404, "Student not found.");
                }
                return res.status(200).json(result.rows[0]);
            }

            const columns = fields.join(", ");
            const placeholders = fields.map((_, index) => `$${index + 1}`).join(", ");
            const result = await pool.query(
                `INSERT INTO students (${columns}) VALUES (${placeholders}) RETURNING *`,
                values
            );
            return res.status(201).json(result.rows[0]);
        }

        if (req.method === "DELETE") {
            const rawId = (req.query && req.query.id) || (req.body && req.body.id);
            const id = Number(rawId);
            if (!Number.isInteger(id) || id < 1) {
                return respondError(res, 400, "A valid student id is required.");
            }

            const result = await pool.query("DELETE FROM students WHERE id = $1 RETURNING id", [id]);
            if (result.rowCount === 0) {
                return respondError(res, 404, "Student not found.");
            }
            return res.status(200).json({ id: result.rows[0].id });
        }

        res.setHeader("Allow", "GET, POST, DELETE");
        return respondError(res, 405, "Method not allowed.");
    } catch (error) {
        console.error("Student API error:", error);
        return respondError(res, 500, "An unexpected database error occurred.");
    }
};
