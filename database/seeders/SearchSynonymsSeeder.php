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
        ];

        foreach ($synonyms as $term => $alternatives) {
            SearchSynonym::query()->updateOrCreate(
                ['term' => $term],
                ['synonyms' => $alternatives],
            );
        }
    }
}
