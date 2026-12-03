<?php

namespace Database\Seeders;

use App\Models\SearchSynonym;
use Illuminate\Database\Seeder;

class SearchSynonymsSeeder extends Seeder
{
    public function run(): void
    {
        $synonyms = [
            'Random Forest' => ['RF', 'forêt aléatoire', 'randomforest'],
            'ACP' => ['PCA', 'analyse en composantes principales', 'principal component analysis'],
            'régression logistique' => ['logistic regression', 'logit'],
            'K-means' => ['kmeans', 'k means', 'clustering', 'segmentation'],
            'séparation entraînement test' => ['train test split', 'train_test_split', 'train/test split'],
            'valeurs manquantes' => ['NaN', 'NA', 'missing values', 'données manquantes', 'imputation'],
            'AFC' => ['CA', 'analyse factorielle des correspondances', 'correspondence analysis'],
            'ACM' => ['MCA', 'analyse des correspondances multiples', 'multiple correspondence analysis'],
            'AFDM' => ['FAMD', 'analyse factorielle de données mixtes'],
            'CAH' => ['classification ascendante hiérarchique', 'hierarchical clustering', 'hclust', 'dendrogramme'],
            'HCPC' => ['classification sur composantes principales'],
            'LDA' => ['AFD', 'analyse discriminante linéaire', 'linear discriminant analysis'],
            'régression linéaire' => ['linear regression', 'OLS', 'moindres carrés', 'lm'],
            'régression régularisée' => ['ridge', 'lasso', 'elastic net', 'glmnet', 'régularisation'],
            'GLM' => ['modèle linéaire généralisé', 'régression de Poisson', 'generalized linear model'],
            'VIF' => ['multicolinéarité', 'variance inflation factor'],
            'arbre de décision' => ['decision tree', 'CART', 'rpart'],
            'gradient boosting' => ['GBM', 'boosting', 'gradient boosting machine'],
            'XGBoost' => ['xgb', 'extreme gradient boosting'],
            'LightGBM' => ['lgbm', 'light gbm'],
            'KNN' => ['k plus proches voisins', 'k-nearest neighbors', 'kppv'],
            'SVM' => ['machine à vecteurs de support', 'séparateur à vaste marge', 'support vector machine'],
            'Bayes naïf' => ['naive bayes', 'classifieur bayésien naïf'],
            'bagging' => ['bootstrap aggregating'],
            'matrice de confusion' => ['confusion matrix', 'précision rappel', 'F1', 'faux positifs'],
            'courbe ROC' => ['ROC', 'AUC', 'aire sous la courbe'],
            'validation croisée' => ['cross-validation', 'cross validation', 'k-fold', 'CV'],
            'recherche d’hyperparamètres' => ['grid search', 'GridSearchCV', 'random search', 'tuning'],
            'surapprentissage' => ['overfitting', 'mon modèle overfit', 'surajustement', 'courbe d’apprentissage'],
            'ANOVA' => ['analyse de la variance', 'aov', 'Tukey'],
            'test de Student' => ['t-test', 't.test', 'comparer deux moyennes', 'Welch'],
            'khi-deux' => ['chi2', 'chi-square', 'chi-deux', 'chisq.test', 'test d’indépendance'],
            'tests non paramétriques' => ['Mann-Whitney', 'Wilcoxon', 'Kruskal-Wallis'],
            'normalité' => ['Shapiro-Wilk', 'shapiro', 'test de normalité', 'QQ-plot'],
            'corrélation' => ['Pearson', 'Spearman', 'Kendall', 'correlation'],
            'p-value' => ['valeur p', 'p valeur', 'significativité'],
            'taille d’effet' => ['effect size', 'd de Cohen', 'êta carré'],
            'bootstrap' => ['intervalle de confiance', 'rééchantillonnage', 'confidence interval'],
            'valeurs aberrantes' => ['outliers', 'outlier', 'IQR', 'z-score'],
            'encodage' => ['one-hot', 'one hot encoding', 'dummies', 'variables indicatrices'],
            'mise à l’échelle' => ['standardisation', 'normalisation', 'StandardScaler', 'scaling', 'centrer réduire'],
            'données déséquilibrées' => ['SMOTE', 'imbalanced', 'classes déséquilibrées', 'sur-échantillonnage'],
            'pipeline' => ['ColumnTransformer', 'recipes', 'fuite de données', 'data leakage'],
            'statistiques descriptives' => ['moyenne', 'médiane', 'écart-type', 'quartiles', 'describe', 'summary'],
            'tableau croisé' => ['crosstab', 'tableau de contingence', 'table'],
            'charger un CSV' => ['read_csv', 'read.csv', 'importer des données', 'lire un fichier', 'csv', 'point-virgule'],
            'manipuler un tableau' => ['dplyr', 'filter', 'mutate', 'select', 'pandas', 'tidyverse'],
            'agréger' => ['groupby', 'group_by', 'summarise', 'aggregate', 'regrouper'],
            'jointure' => ['merge', 'join', 'left_join', 'fusionner des tables'],
            'format long' => ['melt', 'pivot', 'pivot_longer', 'pivot_wider', 'pivot_table'],
            'graphique' => ['visualisation', 'matplotlib', 'ggplot2', 'seaborn', 'plot', 'dataviz'],
            'boîte à moustaches' => ['boxplot', 'box plot'],
            'série temporelle' => ['time series', 'ts', 'prévision', 'forecast', 'chronique'],
            'ARIMA' => ['SARIMA', 'auto.arima', 'Box-Jenkins'],
            'lissage exponentiel' => ['Holt-Winters', 'ETS', 'exponential smoothing'],
            'stationnarité' => ['ADF', 'KPSS', 'Dickey-Fuller', 'différenciation'],
            'autocorrélation' => ['ACF', 'PACF', 'corrélogramme'],
            'SVD' => ['décomposition en valeurs singulières', 'valeurs singulières'],
            'probabilités' => ['loi normale', 'loi binomiale', 'loi de Poisson', 'distribution'],
            'théorème central limite' => ['TCL', 'loi des grands nombres'],
            'descente de gradient' => ['gradient descent', 'SGD', 'learning rate'],
            'réseau de neurones' => ['MLP', 'perceptron', 'neural network', 'deep learning'],
            'détection d’anomalies' => ['Isolation Forest', 'LOF', 'anomaly detection', 'fraude'],
            'DBSCAN' => ['clustering par densité', 'HDBSCAN'],
            'calibration' => ['probabilités calibrées', 'Platt', 'isotonique'],
            'stacking' => ['vote', 'ensemble', 'VotingClassifier', 'StackingClassifier'],
        ];

        foreach ($synonyms as $term => $alternatives) {
            SearchSynonym::query()->updateOrCreate(
                ['term' => $term],
                ['synonyms' => $alternatives],
            );
        }
    }
}
