import { useState, useRef, useEffect } from "react";
import axios from "axios";

export default function GeminiChat() {
    const [message, setMessage] = useState("");
    const [chatHistory, setChatHistory] = useState([]);
    const [loading, setLoading] = useState(false);
    const messagesEndRef = useRef(null);

    const scrollToBottom = () => {
        messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
    };

    useEffect(() => {
        scrollToBottom();
    }, [chatHistory, loading]);

    const sendMessage = async () => {
        if (!message.trim()) return;

        const userMsg = { type: "user", text: message };
        setChatHistory(prev => [...prev, userMsg]);
        setMessage("");
        setLoading(true);

        const thinkingMsg = { type: "bot", text: "Thinking..." };
        setChatHistory(prev => [...prev, thinkingMsg]);

        try {
            const res = await axios.post("http://localhost:8000/api/gemini-chat", { message });
            setChatHistory(prev => {
                const newHistory = [...prev];
                newHistory[newHistory.length - 1] = { type: "bot", text: res.data.reply };
                return newHistory;
            });
        } catch (err) {
            console.error(err);
            setChatHistory(prev => {
                const newHistory = [...prev];
                newHistory[newHistory.length - 1] = { type: "bot", text: "Error sending message." };
                return newHistory;
            });
        } finally {
            setLoading(false);
        }
    };

    const handleKeyPress = (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    };

    // Extract only user questions for the history panel
    const userQuestions = chatHistory.filter(msg => msg.type === "user");

    return (
        <div style={{
            display: "flex",
            gap: "20px",
            maxWidth: "1000px",
            margin: "20px auto"
        }}>
            {/* Left: Chat Interface */}
            <div style={{
                flex: 2,
                display: "flex",
                flexDirection: "column",
                border: "1px solid #ddd",
                borderRadius: "10px",
                padding: "10px",
                height: "600px",
                backgroundColor: "#fafafa"
            }}>
                <h2 style={{ textAlign: "center" }}>Gemini Chat</h2>

                <div style={{
                    flex: 1,
                    overflowY: "auto",
                    padding: "10px",
                    display: "flex",
                    flexDirection: "column",
                    gap: "10px"
                }}>
                    {chatHistory.map((msg, idx) => (
                        <div key={idx} style={{
                            alignSelf: msg.type === "user" ? "flex-end" : "flex-start",
                            backgroundColor: msg.type === "user" ? "#4CAF50" : "#eee",
                            color: msg.type === "user" ? "#fff" : "#000",
                            padding: "8px 12px",
                            borderRadius: "15px",
                            maxWidth: "80%",
                            whiteSpace: "pre-wrap",
                            wordWrap: "break-word",
                            fontStyle: msg.text === "Thinking..." ? "italic" : "normal"
                        }}>
                            {msg.text}
                        </div>
                    ))}
                    <div ref={messagesEndRef} />
                </div>

                <div style={{ display: "flex", marginTop: "10px", gap: "5px" }}>
                    <textarea
                        rows={2}
                        style={{ flex: 1, borderRadius: "10px", padding: "8px" }}
                        value={message}
                        onChange={e => setMessage(e.target.value)}
                        onKeyDown={handleKeyPress}
                        placeholder="Type your message..."
                    />
                    <button
                        onClick={sendMessage}
                        disabled={loading}
                        style={{
                            borderRadius: "10px",
                            padding: "0 20px",
                            backgroundColor: "#2196F3",
                            color: "#fff",
                            border: "none",
                            cursor: "pointer"
                        }}
                    >
                        {loading ? "..." : "Send"}
                    </button>
                </div>
            </div>

            {/* Right: User Questions History */}
            <div style={{
                flex: 1,
                border: "1px solid #ddd",
                borderRadius: "10px",
                padding: "10px",
                height: "600px",
                overflowY: "auto",
                backgroundColor: "#fff"
            }}>
                <h3 style={{ textAlign: "center" }}>History</h3>
                <ul style={{ listStyle: "none", padding: 0 }}>
                    {userQuestions.length === 0 && <li style={{ color: "#888", textAlign: "center" }}>No previous questions</li>}
                    {userQuestions.map((q, idx) => (
                        <li key={idx} style={{
                            padding: "6px 10px",
                            marginBottom: "6px",
                            backgroundColor: "#f1f1f1",
                            borderRadius: "10px",
                            cursor: "pointer",
                            wordWrap: "break-word"
                        }}
                        onClick={() => setMessage(q.text)}
                        >
                            {q.text}
                        </li>
                    ))}
                </ul>
            </div>
        </div>
    );
}
