// ZidiMail — Go example
// Docs: https://zidimails.com/docs
// Sign up free: https://zidimails.com/register

package zidimail

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"os"
	"time"
)

const apiURL = "https://api.zidimails.com/v1/emails"

// Client holds the ZidiMail API key and an HTTP client.
type Client struct {
	apiKey     string
	httpClient *http.Client
}

// EmailRequest is the payload sent to the ZidiMail API.
type EmailRequest struct {
	From    string `json:"from"`
	To      any    `json:"to"` // string or []string
	Subject string `json:"subject"`
	HTML    string `json:"html"`
	Text    string `json:"text,omitempty"`
	ReplyTo string `json:"replyTo,omitempty"`
}

// EmailResponse is the response from the ZidiMail API.
type EmailResponse struct {
	ID     string `json:"id"`
	Status string `json:"status"`
}

// New creates a ZidiMail client using the ZIDIMAIL_API_KEY environment variable.
func New() *Client {
	return &Client{
		apiKey:     os.Getenv("ZIDIMAIL_API_KEY"),
		httpClient: &http.Client{Timeout: 10 * time.Second},
	}
}

// NewWithKey creates a ZidiMail client with an explicit API key.
func NewWithKey(apiKey string) *Client {
	return &Client{
		apiKey:     apiKey,
		httpClient: &http.Client{Timeout: 10 * time.Second},
	}
}

// Send delivers a transactional email via ZidiMail.
func (c *Client) Send(ctx context.Context, req EmailRequest) (*EmailResponse, error) {
	body, err := json.Marshal(req)
	if err != nil {
		return nil, fmt.Errorf("zidimail: marshal: %w", err)
	}

	httpReq, err := http.NewRequestWithContext(ctx, http.MethodPost, apiURL, bytes.NewReader(body))
	if err != nil {
		return nil, fmt.Errorf("zidimail: create request: %w", err)
	}
	httpReq.Header.Set("Authorization", "Bearer "+c.apiKey)
	httpReq.Header.Set("Content-Type", "application/json")

	resp, err := c.httpClient.Do(httpReq)
	if err != nil {
		return nil, fmt.Errorf("zidimail: send: %w", err)
	}
	defer resp.Body.Close()

	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		var apiErr struct{ Message string `json:"message"` }
		json.NewDecoder(resp.Body).Decode(&apiErr) //nolint:errcheck
		return nil, fmt.Errorf("zidimail: API error %d: %s", resp.StatusCode, apiErr.Message)
	}

	var result EmailResponse
	if err := json.NewDecoder(resp.Body).Decode(&result); err != nil {
		return nil, fmt.Errorf("zidimail: decode response: %w", err)
	}
	return &result, nil
}

// ── Usage example ──────────────────────────────────────────────────────────

// func main() {
// 	client := zidimail.New()
// 	ctx := context.Background()
//
// 	result, err := client.Send(ctx, zidimail.EmailRequest{
// 		From:    "hello@yourdomain.com",
// 		To:      "customer@example.com",
// 		Subject: "Your booking is confirmed",
// 		HTML:    "<p>Hi! Your booking for <strong>Saturday 28 June</strong> is confirmed.</p>",
// 		Text:    "Hi! Your booking for Saturday 28 June is confirmed.",
// 	})
// 	if err != nil {
// 		log.Fatal(err)
// 	}
// 	fmt.Println("Sent:", result.ID)
// }
