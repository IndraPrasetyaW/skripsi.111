<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\models\booking;

/**
 * BookingssSearch represents the model behind the search form about `frontend\models\booking`.
 */
class BookingssSearch extends booking
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['nama_lapangan', 'tanggal', 'jam', 'status', 'start_time'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = booking::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'tanggal' => $this->tanggal,
            'start_time' => $this->start_time,
        ]);

        $query->andFilterWhere(['like', 'nama_lapangan', $this->nama_lapangan])
            ->andFilterWhere(['like', 'jam', $this->jam])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
