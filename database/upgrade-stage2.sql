USE dsport;
ALTER TABLE channels ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL;
ALTER TABLE matches ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL;
CREATE INDEX idx_matches_kickoff ON matches(kickoff_at);
CREATE INDEX idx_matches_status ON matches(status);
CREATE INDEX idx_channels_active ON channels(is_active);
CREATE INDEX idx_subscriptions_user_status ON subscriptions(user_id,status);
